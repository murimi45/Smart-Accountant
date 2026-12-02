<?php

namespace App\Services;

use App\Models\ClassTeacher;
use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamMarkSheet;
use App\Models\StudentEnrollment;
use App\Models\TeacherSubjectAssignment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MarkSheetService
{
    public function learners(Exam $exam, int $classId, ?int $streamId): Collection
    {
        return StudentEnrollment::with('student')
            ->where('school_id', $exam->school_id)
            ->where('term_id', $exam->term_id)
            ->where('class_id', $classId)
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->when($streamId, fn ($q) => $q->where('stream_id', $streamId))
            ->get()
            ->sortBy(fn (StudentEnrollment $row) => [
                mb_strtolower((string) $row->student?->full_name),
                (string) $row->student?->admission,
            ])
            ->values();
    }

    public function findSheet(Exam $exam, int $classId, int $subjectId, ?int $streamId): ?ExamMarkSheet
    {
        return ExamMarkSheet::where('exam_id', $exam->id)
            ->where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('stream_scope', $streamId ?: 0)
            ->first();
    }

    public function findOrCreate(Exam $exam, int $classId, int $subjectId, ?int $streamId): ExamMarkSheet
    {
        return DB::transaction(function () use ($exam, $classId, $subjectId, $streamId) {
            $existing = ExamMarkSheet::where('exam_id', $exam->id)
                ->where('class_id', $classId)
                ->where('subject_id', $subjectId)
                ->where('stream_scope', $streamId ?: 0)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return ExamMarkSheet::create([
                'school_id' => $exam->school_id,
                'exam_id' => $exam->id,
                'class_id' => $classId,
                'stream_id' => $streamId,
                'stream_scope' => $streamId ?: 0,
                'subject_id' => $subjectId,
                'status' => ExamMarkSheet::STATUS_DRAFT,
            ]);
        });
    }

    public function teacherIsAssigned(User $user, Exam $exam, int $classId, int $subjectId, ?int $streamId): bool
    {
        $teacher = $user->teacher;
        if (! $teacher || ! $teacher->isActive()) {
            return false;
        }

        return TeacherSubjectAssignment::where('teacher_id', $teacher->id)
            ->where('academic_year_id', $exam->academic_year_id)
            ->where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where(function ($q) use ($exam) {
                $q->whereNull('term_id')->orWhere('term_id', $exam->term_id);
            })
            ->where(function ($q) use ($streamId) {
                if ($streamId) {
                    $q->whereNull('stream_id')->orWhere('stream_id', $streamId);
                } else {
                    $q->whereNull('stream_id');
                }
            })
            ->exists();
    }

    public function canModerateSheet(User $user, ExamMarkSheet $sheet): bool
    {
        $sheet->loadMissing('exam');

        if (! $user->isTeacher() && $user->canModerateResults()) {
            return true;
        }

        if ($user->can_moderate || $user->is_headteacher || $user->teacher?->canModerateResults()) {
            return true;
        }

        $teacher = $user->teacher;
        if (! $teacher) {
            return false;
        }

        $exam = $sheet->exam;

        return ClassTeacher::where('teacher_id', $teacher->id)
            ->where('academic_year_id', $exam->academic_year_id)
            ->where('class_id', $sheet->class_id)
            ->when($sheet->stream_id, function ($q) use ($sheet) {
                $q->where(function ($inner) use ($sheet) {
                    $inner->whereNull('stream_id')->orWhere('stream_id', $sheet->stream_id);
                });
            })
            ->exists();
    }

    /** @param  array<int|string, array{entry?: string, score?: mixed}>  $entries */
    public function save(ExamMarkSheet $sheet, User $user, array $entries): ExamMarkSheet
    {
        return DB::transaction(function () use ($sheet, $user, $entries) {
            $sheet = ExamMarkSheet::whereKey($sheet->id)->lockForUpdate()->firstOrFail();
            $this->assertCanEdit($sheet, $user);
            $this->writeEntries($sheet, $entries);

            activity()
                ->performedOn($sheet)
                ->causedBy($user)
                ->withProperties(['exam_id' => $sheet->exam_id])
                ->log('Mark sheet draft saved');

            return $sheet->fresh();
        });
    }

    /** @param  array<int|string, array{entry?: string, score?: mixed}>  $entries */
    public function submit(ExamMarkSheet $sheet, User $user, array $entries): ExamMarkSheet
    {
        return DB::transaction(function () use ($sheet, $user, $entries) {
            $sheet = ExamMarkSheet::whereKey($sheet->id)->lockForUpdate()->firstOrFail();
            $this->assertCanEdit($sheet, $user);
            $this->writeEntries($sheet, $entries);

            $missing = $this->missingLearners($sheet);
            if ($missing->isNotEmpty()) {
                $names = $missing->map(fn ($row) => $row->student?->full_name)->filter()->take(8)->implode(', ');
                $this->fail('entries', 'Every learner needs a mark, absent or exempt before submit. Still missing: '.$names.'.');
            }

            $from = $sheet->status;
            $sheet->update([
                'status' => ExamMarkSheet::STATUS_SUBMITTED,
                'submitted_at' => now(),
                'submitted_by' => $user->id,
                'return_reason' => null,
            ]);

            $this->audit($sheet, $user, $from, 'submitted');

            return $sheet->fresh();
        });
    }

    public function startReview(ExamMarkSheet $sheet, User $user): ExamMarkSheet
    {
        return $this->transition($sheet, $user, [ExamMarkSheet::STATUS_SUBMITTED], ExamMarkSheet::STATUS_UNDER_REVIEW, 'review', function (ExamMarkSheet $locked) use ($user) {
            $this->assertModerator($locked, $user);
            $locked->update([
                'status' => ExamMarkSheet::STATUS_UNDER_REVIEW,
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
            ]);
        });
    }

    public function returnForCorrection(ExamMarkSheet $sheet, User $user, string $reason): ExamMarkSheet
    {
        $reason = trim($reason);
        if ($reason === '') {
            $this->fail('reason', 'A reason is required when returning marks for correction.');
        }

        return $this->transition($sheet, $user, [ExamMarkSheet::STATUS_UNDER_REVIEW], ExamMarkSheet::STATUS_RETURNED, 'returned', function (ExamMarkSheet $locked) use ($user, $reason) {
            $this->assertModerator($locked, $user);
            $locked->update([
                'status' => ExamMarkSheet::STATUS_RETURNED,
                'return_reason' => $reason,
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
            ]);
        });
    }

    public function approve(ExamMarkSheet $sheet, User $user): ExamMarkSheet
    {
        return $this->transition($sheet, $user, [ExamMarkSheet::STATUS_UNDER_REVIEW], ExamMarkSheet::STATUS_APPROVED, 'approved', function (ExamMarkSheet $locked) use ($user) {
            $this->assertAuthority($user, 'approve marks');
            $locked->update([
                'status' => ExamMarkSheet::STATUS_APPROVED,
                'approved_at' => now(),
                'approved_by' => $user->id,
            ]);
        });
    }

    public function lock(ExamMarkSheet $sheet, User $user): ExamMarkSheet
    {
        return $this->transition($sheet, $user, [ExamMarkSheet::STATUS_APPROVED], ExamMarkSheet::STATUS_LOCKED, 'locked', function (ExamMarkSheet $locked) use ($user) {
            $this->assertAuthority($user, 'lock marks');
            $locked->update([
                'status' => ExamMarkSheet::STATUS_LOCKED,
                'locked_at' => now(),
                'locked_by' => $user->id,
            ]);
        });
    }

    public function publish(ExamMarkSheet $sheet, User $user): ExamMarkSheet
    {
        return $this->transition($sheet, $user, [ExamMarkSheet::STATUS_LOCKED], ExamMarkSheet::STATUS_PUBLISHED, 'published', function (ExamMarkSheet $locked) use ($user) {
            $this->assertAuthority($user, 'publish marks');
            $locked->update([
                'status' => ExamMarkSheet::STATUS_PUBLISHED,
                'published_at' => now(),
                'published_by' => $user->id,
            ]);
        });
    }

    public function reopen(ExamMarkSheet $sheet, User $user, string $reason): ExamMarkSheet
    {
        $reason = trim($reason);
        if ($reason === '') {
            $this->fail('reason', 'A reason is required to reopen marks.');
        }

        return $this->transition(
            $sheet,
            $user,
            [ExamMarkSheet::STATUS_APPROVED, ExamMarkSheet::STATUS_LOCKED, ExamMarkSheet::STATUS_PUBLISHED],
            ExamMarkSheet::STATUS_RETURNED,
            'reopened',
            function (ExamMarkSheet $locked) use ($user, $reason) {
                $this->assertAuthority($user, 'reopen marks');
                $locked->update([
                    'status' => ExamMarkSheet::STATUS_RETURNED,
                    'return_reason' => $reason,
                ]);
            }
        );
    }

    public function counts(ExamMarkSheet $sheet): array
    {
        $learners = $this->learners($sheet->exam, $sheet->class_id, $sheet->stream_id);
        $enteredIds = $sheet->marks->filter(fn (ExamMark $mark) => $mark->isEntered())->pluck('enrollment_id');
        $missing = $learners->reject(fn (StudentEnrollment $row) => $enteredIds->contains($row->id));

        return [
            'total' => $learners->count(),
            'entered' => $learners->count() - $missing->count(),
            'missing' => $missing,
        ];
    }

    private function assertCanEdit(ExamMarkSheet $sheet, User $user): void
    {
        $exam = $sheet->exam()->with(['subjects', 'classes'])->first();
        $sheet->setRelation('exam', $exam);

        if (! $sheet->isEditable()) {
            $this->fail('workflow', 'These marks have already been submitted.');
        }

        if (! $this->teacherIsAssigned($user, $exam, $sheet->class_id, $sheet->subject_id, $sheet->stream_id)) {
            $this->fail('workflow', 'You are not assigned to this class and learning area.');
        }

        if (! $exam->acceptsMarks()) {
            $this->fail('workflow', 'Marks can only be entered while the exam is open and today is inside the marks window.');
        }

        if (! $exam->includesClassStream($sheet->class_id, $sheet->stream_id) || ! $exam->includesSubject($sheet->class_id, $sheet->subject_id)) {
            $this->fail('workflow', 'This class and learning area are not part of the exam.');
        }
    }

    /** @param  array<int|string, array{entry?: string, score?: mixed}>  $entries */
    private function writeEntries(ExamMarkSheet $sheet, array $entries): void
    {
        $exam = $sheet->exam()->with('subjects')->first();
        $sheet->setRelation('exam', $exam);
        $learners = $this->learners($exam, $sheet->class_id, $sheet->stream_id)->keyBy('id');
        $max = $exam->defaultMaxMarks($sheet->class_id, $sheet->subject_id);
        $frozen = $exam->subjects->first(fn ($row) => (int) $row->class_id === (int) $sheet->class_id && (int) $row->subject_id === (int) $sheet->subject_id);
        if ($frozen) {
            $max = $frozen->effectiveMaxMarks();
        }

        foreach ($entries as $enrollmentId => $payload) {
            $enrollment = $learners->get((int) $enrollmentId);
            if (! $enrollment) {
                $this->fail('entries', 'One of the learners is not on this register.');
            }

            $entry = $payload['entry'] ?? ExamMark::ENTRY_MISSING;
            if (! array_key_exists($entry, ExamMark::ENTRIES)) {
                $this->fail('entries', 'Each learner must be a mark, absent, exempt or missing.');
            }

            $score = null;
            if ($entry === ExamMark::ENTRY_MARK) {
                $raw = $payload['score'] ?? null;
                if ($raw === null || $raw === '') {
                    $this->fail('entries', ($enrollment->student?->full_name ?: 'A learner').' is marked but has no score.');
                }
                if (! is_numeric($raw) || (float) $raw < 0 || (float) $raw > $max + 0.001) {
                    $this->fail('entries', ($enrollment->student?->full_name ?: 'A learner').' must be a score from 0 to '.(int) $max.'.');
                }
                $score = round((float) $raw, 2);
            }

            ExamMark::updateOrCreate(
                [
                    'exam_mark_sheet_id' => $sheet->id,
                    'student_id' => $enrollment->student_id,
                ],
                [
                    'school_id' => $sheet->school_id,
                    'enrollment_id' => $enrollment->id,
                    'entry' => $entry,
                    'score' => $score,
                ]
            );
        }
    }

    private function missingLearners(ExamMarkSheet $sheet): Collection
    {
        $sheet->unsetRelation('marks');
        $entered = $sheet->marks()->where('entry', '!=', ExamMark::ENTRY_MISSING)->pluck('enrollment_id');

        return $this->learners($sheet->exam, $sheet->class_id, $sheet->stream_id)
            ->reject(fn (StudentEnrollment $row) => $entered->contains($row->id))
            ->values();
    }

    private function assertModerator(ExamMarkSheet $sheet, User $user): void
    {
        if (! $this->canModerateSheet($user, $sheet)) {
            $this->fail('workflow', 'Only the class teacher, or a user allowed to moderate, can review these marks.');
        }
    }

    private function assertAuthority(User $user, string $action): void
    {
        if (! $user->hasExamAuthority()) {
            $this->fail('workflow', 'Only a headteacher or a user who can publish results may '.$action.'.');
        }
    }

    private function transition(ExamMarkSheet $sheet, User $user, array $fromStatuses, string $to, string $action, callable $apply): ExamMarkSheet
    {
        return DB::transaction(function () use ($sheet, $user, $fromStatuses, $to, $action, $apply) {
            $locked = ExamMarkSheet::whereKey($sheet->id)->lockForUpdate()->firstOrFail();
            if (! in_array($locked->status, $fromStatuses, true)) {
                $this->fail('workflow', 'These marks cannot move from '.$locked->statusLabel().' to '.ExamMarkSheet::STATUSES[$to].'.');
            }

            $from = $locked->status;
            $apply($locked);
            $fresh = $locked->fresh();
            $this->audit($fresh, $user, $from, $action);
            app(GradingService::class)->syncSheet($fresh);

            return $fresh->fresh();
        });
    }

    private function audit(ExamMarkSheet $sheet, User $user, string $from, string $action): void
    {
        activity()
            ->performedOn($sheet)
            ->causedBy($user)
            ->withProperties([
                'exam_id' => $sheet->exam_id,
                'from' => $from,
                'to' => $sheet->status,
                'reason' => $sheet->return_reason,
            ])
            ->log("Mark sheet {$action}");
    }

    private function fail(string $key, string $message): void
    {
        throw ValidationException::withMessages([$key => $message]);
    }
}
