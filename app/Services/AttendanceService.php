<?php

namespace App\Services;

use App\Models\AttendanceMark;
use App\Models\AttendanceRegister;
use App\Models\AttendanceSetting;
use App\Models\Classes;
use App\Models\Stream;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Term;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function __construct(private ResultsAnalysis $analysis)
    {
    }

    public function settings(): AttendanceSetting
    {
        return AttendanceSetting::firstOrCreate(
            ['school_id' => auth()->user()->school_id],
            [
                'sessions' => ['Morning'],
                'school_days' => [1, 2, 3, 4, 5],
                'required_days' => null,
                'late_counts_as' => AttendanceSetting::LATE_PRESENT,
            ]
        );
    }

    public function canMark(User $user, int $yearId, int $classId, ?int $streamId): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $scope = $this->analysis->scope($user, $yearId);

        if ($streamId) {
            return $this->analysis->allowsClass($scope, $classId, $streamId);
        }

        $wholeClass = $scope['posts']->contains(fn ($post) => (int) $post->class_id === $classId && $post->stream_id === null)
            || $scope['assignments']->contains(fn ($row) => (int) $row->class_id === $classId && $row->stream_id === null);

        if ($wholeClass) {
            return true;
        }

        return Stream::where('class_id', $classId)->doesntExist()
            && $this->analysis->allowsClass($scope, $classId, null);
    }

    /** @return Collection<int, Classes> */
    public function classesFor(User $user, int $yearId): Collection
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return Classes::orderBy('order')->orderBy('name')->get();
        }

        $scope = $this->analysis->scope($user, $yearId);
        $ids = $scope['posts']->pluck('class_id')
            ->merge($scope['assignments']->pluck('class_id'))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        return Classes::whereIn('id', $ids)->orderBy('order')->orderBy('name')->get();
    }

    /** @return Collection<int, Stream> */
    public function streamsFor(User $user, int $yearId, int $classId): Collection
    {
        $streams = Stream::where('class_id', $classId)->orderBy('name')->get();

        if ($user->isAdmin() || $user->isSuperAdmin() || $this->canMark($user, $yearId, $classId, null)) {
            return $streams;
        }

        $scope = $this->analysis->scope($user, $yearId);

        return $streams
            ->filter(fn (Stream $stream) => $this->analysis->allowsClass($scope, $classId, (int) $stream->id))
            ->values();
    }

    /** @return Collection<int, StudentEnrollment> */
    public function learners(Term $term, int $classId, ?int $streamId): Collection
    {
        return StudentEnrollment::with('student')
            ->where('term_id', $term->id)
            ->where('class_id', $classId)
            ->when($streamId, fn ($query) => $query->where('stream_id', $streamId))
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->get()
            ->sortBy(fn (StudentEnrollment $row) => mb_strtolower((string) $row->student?->full_name))
            ->values();
    }

    /** @param  array<int|string, string>  $statuses */
    public function save(
        User $user,
        Term $term,
        Classes $class,
        ?int $streamId,
        string $date,
        string $session,
        array $statuses,
    ): AttendanceRegister {
        $settings = $this->settings();
        $day = Carbon::parse($date)->startOfDay();
        $schoolDays = array_map('intval', $settings->school_days ?: []);

        if (! in_array($day->dayOfWeekIso, $schoolDays, true)) {
            throw ValidationException::withMessages([
                'register_date' => 'That date is not a school day.',
            ]);
        }

        if ($term->start_date && $day->lt($term->start_date->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                'register_date' => 'That date is outside the term.',
            ]);
        }

        if ($term->end_date && $day->gt($term->end_date->copy()->endOfDay())) {
            throw ValidationException::withMessages([
                'register_date' => 'That date is outside the term.',
            ]);
        }

        if (! in_array($session, $settings->sessions ?: [], true)) {
            throw ValidationException::withMessages([
                'session' => 'That session is not in the attendance settings.',
            ]);
        }

        $learners = $this->learners($term, (int) $class->id, $streamId);
        if ($learners->isEmpty()) {
            throw ValidationException::withMessages([
                'marks' => 'There are no learners enrolled in this class for the term.',
            ]);
        }

        foreach ($learners as $enrollment) {
            $status = $statuses[$enrollment->student_id] ?? $statuses[(string) $enrollment->student_id] ?? null;
            if (! isset(AttendanceMark::STATUSES[$status])) {
                throw ValidationException::withMessages([
                    'marks' => 'Mark every learner as present, absent, late, or excused.',
                ]);
            }
        }

        $register = DB::transaction(function () use ($user, $term, $class, $streamId, $day, $session, $learners, $statuses) {
            $register = AttendanceRegister::firstOrCreate(
                [
                    'school_id' => $user->school_id,
                    'class_id' => $class->id,
                    'stream_key' => (int) ($streamId ?: 0),
                    'register_date' => $day->toDateString(),
                    'session' => $session,
                ],
                [
                    'academic_year_id' => $term->academic_year_id,
                    'term_id' => $term->id,
                    'stream_id' => $streamId,
                    'recorded_by' => $user->id,
                ]
            );

            $register->fill([
                'academic_year_id' => $term->academic_year_id,
                'term_id' => $term->id,
                'stream_id' => $streamId,
                'recorded_by' => $user->id,
            ])->save();

            $keep = [];
            foreach ($learners as $enrollment) {
                $status = $statuses[$enrollment->student_id] ?? $statuses[(string) $enrollment->student_id];
                $mark = AttendanceMark::updateOrCreate(
                    [
                        'attendance_register_id' => $register->id,
                        'student_id' => $enrollment->student_id,
                    ],
                    [
                        'school_id' => $user->school_id,
                        'enrollment_id' => $enrollment->id,
                        'status' => $status,
                    ]
                );
                $keep[] = $mark->id;
            }

            AttendanceMark::where('attendance_register_id', $register->id)
                ->whereNotIn('id', $keep)
                ->delete();

            return $register;
        });

        activity()
            ->performedOn($register)
            ->causedBy($user)
            ->withProperties([
                'class_id' => $class->id,
                'register_date' => $day->toDateString(),
                'session' => $session,
            ])
            ->log('Attendance register saved');

        return $register;
    }

    public function summary(Student $student, Term $term): string
    {
        $enrollment = StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->where('term_id', $term->id)
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->first();

        if (! $enrollment) {
            return 'Not yet recorded';
        }

        $registerIds = AttendanceRegister::query()
            ->where('term_id', $term->id)
            ->where('class_id', $enrollment->class_id)
            ->when(
                $enrollment->stream_id,
                fn ($query) => $query->where('stream_id', $enrollment->stream_id),
                fn ($query) => $query->whereNull('stream_id')
            )
            ->pluck('id');

        $marks = AttendanceMark::query()
            ->where('student_id', $student->id)
            ->whereIn('attendance_register_id', $registerIds)
            ->get();

        if ($marks->isEmpty()) {
            return 'Not yet recorded';
        }

        $settings = $this->settings();
        $present = $marks->where('status', AttendanceMark::PRESENT)->count();
        $absent = $marks->where('status', AttendanceMark::ABSENT)->count();
        $late = $marks->where('status', AttendanceMark::LATE)->count();
        $excused = $marks->where('status', AttendanceMark::EXCUSED)->count();
        $attended = $present + $excused + ($settings->lateCountsAsAbsent() ? 0 : $late);
        $missed = $absent + ($settings->lateCountsAsAbsent() ? $late : 0);
        $sessions = max(1, count($settings->sessions ?: []));
        $expected = $settings->required_days
            ? (int) $settings->required_days * $sessions
            : $marks->count();
        $percent = $expected > 0 ? (int) round(($attended / $expected) * 100) : 0;

        return sprintf(
            'Attended %d of %d (%d%%). Absent %d, late %d, excused %d.',
            $attended,
            $expected,
            $percent,
            $missed,
            $late,
            $excused
        );
    }
}
