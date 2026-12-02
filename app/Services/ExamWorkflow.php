<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamStatusChange;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All exam status transitions and marks-window changes live here so the rules
 * are enforced in one place and every sensitive change leaves an audit record.
 *
 * Draft -> Open -> Closed -> Published
 *
 * Sensitive actions (publish, reopen, unpublish, change window) require
 * User::hasExamAuthority() — a plain admin is not enough. Reopen, unpublish and
 * window changes also require a written reason.
 */
class ExamWorkflow
{
    /** Draft -> Open */
    public function open(Exam $exam, User $user): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertStatus($exam, [Exam::STATUS_DRAFT], 'Only a draft exam can be opened.');

        $exam->loadMissing(['classes', 'subjects']);

        if ($exam->classes->isEmpty() || $exam->subjects->isEmpty()) {
            $this->fail('workflow', 'Add at least one class and one learning area before opening the exam.');
        }

        $classIdsWithSubjects = $exam->subjects->pluck('class_id')->unique();
        $missing = $exam->classes->pluck('class_id')->unique()->diff($classIdsWithSubjects);
        if ($missing->isNotEmpty()) {
            $this->fail('workflow', 'Every participating class needs at least one learning area.');
        }

        if (! $exam->marks_open_date || ! $exam->marks_close_date) {
            $this->fail('workflow', 'Set the marks entry open and close dates before opening the exam.');
        }

        if ($exam->marks_close_date->lt($exam->marks_open_date)) {
            $this->fail('workflow', 'The marks close date cannot be before the open date.');
        }

        return DB::transaction(function () use ($exam, $user) {
            $exam->snapshotMaxMarks();

            $from = $exam->status;
            $exam->update([
                'status' => Exam::STATUS_OPEN,
                'opened_at' => now(),
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_OPENED, $from, null, null);

            return $exam->fresh();
        });
    }

    /** Open -> Closed */
    public function close(Exam $exam, User $user): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertStatus($exam, [Exam::STATUS_OPEN], 'Only an open exam can be closed.');

        return DB::transaction(function () use ($exam, $user) {
            $from = $exam->status;
            $exam->update([
                'status' => Exam::STATUS_CLOSED,
                'closed_at' => now(),
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_CLOSED, $from, null, null);

            return $exam->fresh();
        });
    }

    /** Closed -> Published (authority required) */
    public function publish(Exam $exam, User $user): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertAuthority($user, 'publish results');
        $this->assertStatus($exam, [Exam::STATUS_CLOSED], 'Close the exam before publishing its results.');

        return DB::transaction(function () use ($exam, $user) {
            $from = $exam->status;
            $exam->update([
                'status' => Exam::STATUS_PUBLISHED,
                'published_at' => now(),
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_PUBLISHED, $from, null, null);

            return $exam->fresh();
        });
    }

    /**
     * Closed -> Open again, with a new marks window so teachers can continue.
     * Authority + reason required.
     */
    public function reopen(Exam $exam, User $user, string $reason, ?string $newOpen, string $newClose): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertAuthority($user, 'reopen an exam');
        $this->assertStatus($exam, [Exam::STATUS_CLOSED], 'Only a closed exam can be reopened. Unpublish it first if it was published.');
        $reason = $this->requireReason($reason);

        [$open, $close] = $this->resolveWindow($exam, $newOpen, $newClose);

        if ($close->lt(now()->startOfDay())) {
            $this->fail('marks_close_date', 'The new close date must be today or later, otherwise teachers still cannot enter marks.');
        }

        return DB::transaction(function () use ($exam, $user, $reason, $open, $close) {
            $from = $exam->status;
            $oldOpen = $exam->marks_open_date;
            $oldClose = $exam->marks_close_date;

            $exam->update([
                'status' => Exam::STATUS_OPEN,
                'marks_open_date' => $open->toDateString(),
                'marks_close_date' => $close->toDateString(),
                'closed_at' => null,
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_REOPENED, $from, $reason, [
                'old_open_date' => $oldOpen,
                'old_close_date' => $oldClose,
                'new_open_date' => $open,
                'new_close_date' => $close,
            ]);

            return $exam->fresh();
        });
    }

    /** Published -> Closed. Authority + reason required. */
    public function unpublish(Exam $exam, User $user, string $reason): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertAuthority($user, 'unpublish results');
        $this->assertStatus($exam, [Exam::STATUS_PUBLISHED], 'Only a published exam can be unpublished.');
        $reason = $this->requireReason($reason);

        return DB::transaction(function () use ($exam, $user, $reason) {
            $from = $exam->status;
            $exam->update([
                'status' => Exam::STATUS_CLOSED,
                'published_at' => null,
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_UNPUBLISHED, $from, $reason, null);

            return $exam->fresh();
        });
    }

    /**
     * Extend (or adjust) the marks window of an Open exam. Authority + reason required.
     * Exam-wide only: there are deliberately no per-teacher exceptions.
     */
    public function changeWindow(Exam $exam, User $user, string $reason, ?string $newOpen, string $newClose): Exam
    {
        $this->assertNotLockedByYear($exam);
        $this->assertAuthority($user, 'change the marks window');
        $this->assertStatus($exam, [Exam::STATUS_OPEN], 'The marks window can only be changed while the exam is open. Reopen a closed exam instead.');
        $reason = $this->requireReason($reason);

        [$open, $close] = $this->resolveWindow($exam, $newOpen, $newClose);

        return DB::transaction(function () use ($exam, $user, $reason, $open, $close) {
            $oldOpen = $exam->marks_open_date;
            $oldClose = $exam->marks_close_date;

            $exam->update([
                'marks_open_date' => $open->toDateString(),
                'marks_close_date' => $close->toDateString(),
            ]);

            $this->record($exam, $user, ExamStatusChange::ACTION_WINDOW_CHANGED, $exam->status, $reason, [
                'old_open_date' => $oldOpen,
                'old_close_date' => $oldClose,
                'new_open_date' => $open,
                'new_close_date' => $close,
            ]);

            return $exam->fresh();
        });
    }

    // ── Internals ────────────────────────────────────────────────

    /** @return array{0: Carbon, 1: Carbon} */
    private function resolveWindow(Exam $exam, ?string $newOpen, string $newClose): array
    {
        $open = $newOpen ? Carbon::parse($newOpen) : $exam->marks_open_date;
        $close = Carbon::parse($newClose);

        if (! $open) {
            $this->fail('marks_open_date', 'A marks open date is required.');
        }

        if ($close->lt($open)) {
            $this->fail('marks_close_date', 'The close date cannot be before the open date.');
        }

        return [$open, $close];
    }

    private function record(Exam $exam, User $user, string $action, ?string $from, ?string $reason, ?array $dates): void
    {
        $exam->refresh();

        ExamStatusChange::create([
            'school_id' => $exam->school_id,
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'action' => $action,
            'from_status' => $from,
            'to_status' => $exam->status,
            'old_open_date' => $dates['old_open_date'] ?? null,
            'old_close_date' => $dates['old_close_date'] ?? null,
            'new_open_date' => $dates['new_open_date'] ?? null,
            'new_close_date' => $dates['new_close_date'] ?? null,
            'reason' => $reason,
        ]);

        activity()
            ->performedOn($exam)
            ->causedBy($user)
            ->withProperties([
                'action' => $action,
                'from' => $from,
                'to' => $exam->status,
                'reason' => $reason,
            ])
            ->log("Exam {$action}: {$exam->name}");
    }

    private function assertNotLockedByYear(Exam $exam): void
    {
        $exam->loadMissing('academicYear');

        if ($exam->isLockedByYear()) {
            $this->fail('workflow', 'This exam belongs to a closed academic year and is locked.');
        }
    }

    private function assertStatus(Exam $exam, array $allowed, string $message): void
    {
        if (! in_array($exam->status, $allowed, true)) {
            $this->fail('workflow', $message);
        }
    }

    private function assertAuthority(User $user, string $what): void
    {
        if (! $user->hasExamAuthority()) {
            $this->fail(
                'authority',
                "You are not authorised to {$what}. This needs a headteacher or a user with the \"Can publish results\" permission (set under Admins)."
            );
        }
    }

    private function requireReason(?string $reason): string
    {
        $reason = trim((string) $reason);

        if ($reason === '') {
            $this->fail('reason', 'A reason is required for this action. It is saved in the audit record.');
        }

        return $reason;
    }

    private function fail(string $key, string $message): never
    {
        throw ValidationException::withMessages([$key => $message]);
    }
}
