<?php

namespace App\Services;

use App\Models\AcademicCalendar;
use App\Models\Classes;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\ReportCard;
use App\Models\ReportCardComment;
use App\Models\ReportCardSetting;
use App\Models\ReportCardVersion;
use App\Models\Schools;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Term;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ReportCardService
{
    public function __construct(
        private ResultsAnalysis $analysis,
        private AttendanceService $attendance,
    ) {
    }

    public function settings(): ReportCardSetting
    {
        return ReportCardSetting::firstOrCreate(
            ['school_id' => auth()->user()->school_id],
            [
                'presentation' => ReportCardSetting::PRESENTATION_CBC,
                'show_scores' => true,
                'show_grades' => true,
                'show_positions' => true,
                'show_comments' => true,
                'show_attendance' => true,
                'show_fees' => false,
                'fee_policy' => ReportCardSetting::FEE_OFF,
                'class_teacher_label' => 'Class teacher',
                'headteacher_label' => 'Headteacher',
            ]
        );
    }

    public function feeBalance(int $schoolId, int $studentId, int $termId): float
    {
        return round((float) Invoice::query()
            ->where('school_id', $schoolId)
            ->where('student_id', $studentId)
            ->where('term_id', $termId)
            ->collectible()
            ->sum('balance'), 2);
    }

    public function canPublishWithBalance(ReportCardSetting $settings, float $balance): bool
    {
        return $settings->fee_policy !== ReportCardSetting::FEE_BLOCK_PUBLISH || $balance <= 0;
    }

    public function canDownloadWithBalance(ReportCardSetting $settings, float $balance): bool
    {
        return $settings->fee_policy !== ReportCardSetting::FEE_BLOCK_DOWNLOAD || $balance <= 0;
    }

    public function ensure(Student $student, Term $term, ?StudentEnrollment $enrollment = null): ReportCard
    {
        $enrollment ??= $this->enrollment($student, $term);

        return ReportCard::firstOrCreate(
            [
                'school_id' => $student->school_id,
                'term_id' => $term->id,
                'student_id' => $student->id,
            ],
            [
                'academic_year_id' => $term->academic_year_id,
                'enrollment_id' => $enrollment?->id,
                'class_id' => $enrollment?->class_id,
                'stream_id' => $enrollment?->stream_id,
                'status' => ReportCard::STATUS_DRAFT,
            ]
        );
    }

    public function canView(User $user, Student $student, Term $term): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return (int) $student->school_id === (int) $user->school_id;
        }

        return $this->analysis->teacherCanOpenLearner($user, $student);
    }

    public function canEditSubject(User $user, int $yearId, int $classId, int $subjectId): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        return $this->analysis->allowsSubject($this->analysis->scope($user, $yearId), $classId, $subjectId);
    }

    public function canEditClassComment(User $user, int $yearId, int $classId): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $scope = $this->analysis->scope($user, $yearId);

        return $scope['posts']->contains(fn ($post) => (int) $post->class_id === $classId);
    }

    /** @param  array<int|string, string|null>  $subjectComments */
    public function saveComments(User $user, ReportCard $card, array $subjectComments, ?string $classComment, ?string $headComment): ReportCard
    {
        $classId = (int) ($card->class_id ?: $this->enrollment($card->student, $card->term)?->class_id);
        $yearId = (int) $card->academic_year_id;

        if ($this->canEditClassComment($user, $yearId, $classId)) {
            $card->class_teacher_comment = $this->blank($classComment);
        }

        if ($user->canPublishReports()) {
            $card->headteacher_comment = $this->blank($headComment);
        }

        $card->save();

        foreach ($subjectComments as $subjectId => $comment) {
            if (! $this->canEditSubject($user, $yearId, $classId, (int) $subjectId)) {
                continue;
            }

            ReportCardComment::updateOrCreate(
                [
                    'report_card_id' => $card->id,
                    'subject_id' => (int) $subjectId,
                ],
                [
                    'school_id' => $card->school_id,
                    'comment' => $this->blank($comment),
                    'updated_by' => $user->id,
                ]
            );
        }

        return $card->fresh('comments');
    }

    public function publish(User $user, ReportCard $card): ReportCard
    {
        if (! $user->canPublishReports()) {
            throw ValidationException::withMessages([
                'publish' => 'You are not allowed to publish report cards.',
            ]);
        }

        $document = $this->document($card->student, $card->term, $card);
        if ($document['subjects'] === []) {
            throw ValidationException::withMessages([
                'publish' => 'Approve marks before publishing this report card.',
            ]);
        }

        if (! $this->canPublishWithBalance($this->settings(), (float) $document['fee_balance'])) {
            throw ValidationException::withMessages([
                'publish' => $card->student->full_name.' has a fee balance of KSh '.number_format((float) $document['fee_balance'], 2).'. Publishing is blocked until it is cleared.',
            ]);
        }

        $document['status'] = 'Published';
        $next = ((int) $card->versions()->max('version')) + 1;
        $document['version'] = $next;
        $document['published_on'] = now()->format('d M Y');

        ReportCardVersion::create([
            'school_id' => $card->school_id,
            'report_card_id' => $card->id,
            'version' => $next,
            'snapshot' => $document,
            'published_at' => now(),
            'published_by' => $user->id,
        ]);

        $card->update([
            'status' => ReportCard::STATUS_PUBLISHED,
            'published_at' => now(),
            'published_by' => $user->id,
            'class_id' => $document['class_id'],
            'stream_id' => $document['stream_id'],
            'enrollment_id' => $document['enrollment_id'],
        ]);

        activity()
            ->performedOn($card)
            ->causedBy($user)
            ->withProperties(['version' => $next, 'student_id' => $card->student_id])
            ->log('Report card published');

        return $card->fresh('versions');
    }

    /** @return array<string, mixed> */
    public function document(Student $student, Term $term, ?ReportCard $card = null): array
    {
        $card ??= $this->ensure($student, $term);
        $card->loadMissing('comments.subject');
        $term->loadMissing('academicYear');
        $settings = $this->settings();
        $school = Schools::find($student->school_id);
        $enrollment = $this->enrollment($student, $term);
        $results = ExamResult::with(['subject', 'exam', 'gradingScheme'])
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->get();

        $classId = (int) ($enrollment?->class_id ?: $results->first()?->class_id ?: $card->class_id);
        $className = $enrollment?->schoolClass?->name
            ?: $results->first()?->schoolClass?->name
            ?: Classes::find($classId)?->name
            ?: 'Class';
        $streamName = $enrollment?->stream?->name;

        $comments = $card->comments->keyBy(fn (ReportCardComment $comment) => (int) $comment->subject_id);
        $subjects = $this->subjectRows($results, $comments);
        $balance = $this->feeBalance((int) $student->school_id, (int) $student->id, (int) $term->id);
        $showFee = $settings->show_fees || in_array($settings->fee_policy, [ReportCardSetting::FEE_WARN, ReportCardSetting::FEE_BLOCK_DOWNLOAD, ReportCardSetting::FEE_BLOCK_PUBLISH], true);
        $calendar = AcademicCalendar::where('term_id', $term->id)->first();

        $percents = array_values(array_filter(array_column($subjects, 'percentage_value'), fn ($value) => $value !== null));

        return [
            'status' => $card->isPublished() ? 'Published' : 'Draft',
            'version' => $card->versions()->max('version'),
            'published_on' => $card->published_at?->format('d M Y'),
            'presentation' => $settings->presentation,
            'grade_heading' => $settings->gradeHeading(),
            'school' => $this->schoolBlock($school, $settings),
            'year' => $term->academicYear?->name,
            'term' => $term->name,
            'learner' => $student->full_name,
            'admission' => $student->admission,
            'class' => trim($className.' '.($streamName ?? '')),
            'class_id' => $classId ?: null,
            'stream_id' => $enrollment?->stream_id ?: $card->stream_id,
            'enrollment_id' => $enrollment?->id,
            'subjects' => $subjects,
            'mean' => $percents === [] ? null : round(array_sum($percents) / count($percents), 2),
            'class_teacher_comment' => $card->class_teacher_comment,
            'headteacher_comment' => $card->headteacher_comment,
            'class_teacher_label' => $settings->class_teacher_label ?: 'Class teacher',
            'headteacher_label' => $settings->headteacher_label ?: 'Headteacher',
            'headteacher_name' => $settings->headteacher_name,
            'attendance' => $this->attendance->summary($student, $term),
            'next_term' => $calendar?->next_term_opening_date?->format('d M Y') ?? 'Not set',
            'fee_balance' => $balance,
            'fee_line' => $showFee ? 'Fee balance: KSh '.number_format($balance, 2) : null,
            'fee_warning' => $balance > 0 && $settings->fee_policy !== ReportCardSetting::FEE_OFF
                ? 'Outstanding fee balance of KSh '.number_format($balance, 2).'.'
                : null,
            'show_scores' => $settings->show_scores,
            'show_grades' => $settings->show_grades,
            'show_positions' => $settings->show_positions && $subjects !== [] && collect($subjects)->contains(fn ($row) => $row['position'] !== null),
            'show_comments' => $settings->show_comments,
            'show_attendance' => $settings->show_attendance,
        ];
    }

    /** A filled sample used by Settings → Report cards → Preview. */
    public function sampleDocument(): array
    {
        $settings = $this->settings();
        $school = Schools::find(auth()->user()->school_id);
        $term = Term::with('academicYear')->orderByDesc('start_date')->first();

        return [
            'status' => 'Sample',
            'version' => null,
            'published_on' => null,
            'presentation' => $settings->presentation,
            'grade_heading' => $settings->gradeHeading(),
            'school' => $this->schoolBlock($school, $settings),
            'year' => $term?->academicYear?->name ?? now()->year,
            'term' => $term?->name ?? 'Term 1',
            'learner' => 'Amina Wanjiku',
            'admission' => 'ADM-001',
            'class' => 'Grade 4 East',
            'class_id' => null,
            'stream_id' => null,
            'enrollment_id' => null,
            'subjects' => [
                ['subject_id' => 1, 'name' => 'Mathematics', 'score' => '78 / 100', 'grade' => $settings->isCbc() ? 'ME' : 'A', 'position' => 4, 'percentage_value' => 78, 'comment' => 'Works accurately', 'detail' => ''],
                ['subject_id' => 2, 'name' => 'English', 'score' => '81 / 100', 'grade' => $settings->isCbc() ? 'ME' : 'A', 'position' => 3, 'percentage_value' => 81, 'comment' => 'Clear writing', 'detail' => ''],
                ['subject_id' => 3, 'name' => 'Kiswahili', 'score' => '70 / 100', 'grade' => $settings->isCbc() ? 'AE' : 'B', 'position' => 8, 'percentage_value' => 70, 'comment' => 'Keep reading aloud', 'detail' => ''],
            ],
            'mean' => 76.33,
            'class_teacher_comment' => 'Amina is settled and contributes well in class.',
            'headteacher_comment' => 'A good term. Keep up the effort.',
            'class_teacher_label' => $settings->class_teacher_label ?: 'Class teacher',
            'headteacher_label' => $settings->headteacher_label ?: 'Headteacher',
            'headteacher_name' => $settings->headteacher_name,
            'attendance' => 'Present 48 of 52 days',
            'next_term' => '05 Jan 2027',
            'fee_balance' => 0,
            'fee_line' => $settings->show_fees ? 'Fee balance: KSh 0.00' : null,
            'fee_warning' => null,
            'show_scores' => $settings->show_scores,
            'show_grades' => $settings->show_grades,
            'show_positions' => $settings->show_positions,
            'show_comments' => $settings->show_comments,
            'show_attendance' => $settings->show_attendance,
        ];
    }

    /** @return array<string, mixed> */
    private function schoolBlock(?Schools $school, ReportCardSetting $settings): array
    {
        return [
            'name' => $school?->school_name ?? 'School',
            'address' => $school?->address,
            'phone' => $school?->phone,
            'email' => $school?->email,
            'motto' => $settings->motto,
            'logo' => $school?->logoDataUri(),
        ];
    }

    public function enrollment(Student $student, Term $term): ?StudentEnrollment
    {
        return StudentEnrollment::with(['schoolClass', 'stream'])
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->first();
    }

    /** @param  Collection<int, ExamResult>  $results
     * @param  Collection<int, ReportCardComment>  $comments
     * @return array<int, array<string, mixed>>
     */
    private function subjectRows(Collection $results, Collection $comments): array
    {
        $rows = [];

        foreach ($results->groupBy('subject_id') as $subjectId => $items) {
            $marked = $items->filter(fn (ExamResult $row) => $row->isMark() && $row->percentage !== null)->values();
            $weighted = $marked->filter(fn (ExamResult $row) => $row->exam_weight !== null && (float) $row->exam_weight > 0)->values();
            $percentage = null;
            if ($weighted->count() > 1) {
                $percentage = round(
                    $weighted->sum(fn (ExamResult $row) => (float) $row->percentage * (float) $row->exam_weight)
                    / (float) $weighted->sum(fn (ExamResult $row) => (float) $row->exam_weight),
                    2
                );
            } elseif ($marked->isNotEmpty()) {
                $percentage = round((float) $marked->avg('percentage'), 2);
            }

            $primary = $marked->count() === 1 ? $marked->first() : null;
            $schemeIds = $marked->pluck('grading_scheme_id')->filter()->unique();
            $grade = $primary?->grade_label;
            if (! $grade && $percentage !== null && $schemeIds->count() === 1) {
                $grade = app(GradingService::class)->labelForPercentage($marked->first()->gradingScheme, $percentage);
            }

            $rows[] = [
                'subject_id' => (int) $subjectId,
                'name' => $items->first()->subject?->name ?? 'Learning area',
                'score' => $primary && $primary->score !== null
                    ? ExamResult::formatNumber($primary->score).' / '.ExamResult::formatNumber($primary->max_marks)
                    : ($percentage !== null ? ExamResult::formatNumber($percentage).'%' : '—'),
                'grade' => $grade ?: '—',
                'position' => $primary?->position,
                'percentage_value' => $percentage,
                'comment' => $comments->get((int) $subjectId)?->comment,
                'detail' => $items->count() > 1
                    ? $items->map(fn (ExamResult $row) => ($row->exam?->name ?? 'Exam').' '.($row->isMark() ? ExamResult::formatNumber($row->percentage).'%' : $row->entry))->implode(' · ')
                    : '',
            ];
        }

        usort($rows, fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        return $rows;
    }

    private function blank(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
