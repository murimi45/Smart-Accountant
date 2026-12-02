<?php

namespace App\Services;

use App\Models\Classes;
use App\Models\ClassTeacher;
use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamResult;
use App\Models\GradingScheme;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\TeacherSubjectAssignment;
use App\Models\User;
use Illuminate\Support\Collection;

class ResultsAnalysis
{
    public function __construct(private GradingService $grading)
    {
    }

    /** @return array{all: bool, assignments: Collection, posts: Collection} */
    public function scope(User $user, int $yearId): array
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return ['all' => true, 'assignments' => collect(), 'posts' => collect()];
        }

        $teacherId = $user->teacher?->id;
        if (! $teacherId) {
            return ['all' => false, 'assignments' => collect(), 'posts' => collect()];
        }

        return [
            'all' => false,
            'assignments' => TeacherSubjectAssignment::where('teacher_id', $teacherId)
                ->where('academic_year_id', $yearId)
                ->get(),
            'posts' => ClassTeacher::where('teacher_id', $teacherId)
                ->where('academic_year_id', $yearId)
                ->get(),
        ];
    }

    public function allowsClass(array $scope, int $classId, ?int $streamId = null): bool
    {
        if ($scope['all']) {
            return true;
        }

        foreach ($scope['posts'] as $post) {
            if ((int) $post->class_id === $classId && $this->streamMatches($post->stream_id, $streamId)) {
                return true;
            }
        }

        return $scope['assignments']->contains(
            fn ($row) => (int) $row->class_id === $classId && $this->streamMatches($row->stream_id, $streamId)
        );
    }

    public function allowsSubject(array $scope, int $classId, int $subjectId, ?int $streamId = null): bool
    {
        if ($scope['all']) {
            return true;
        }

        foreach ($scope['posts'] as $post) {
            if ((int) $post->class_id === $classId && $this->streamMatches($post->stream_id, $streamId)) {
                return true;
            }
        }

        return $scope['assignments']->contains(function ($row) use ($classId, $subjectId, $streamId) {
            if ((int) $row->class_id !== $classId || (int) $row->subject_id !== $subjectId) {
                return false;
            }

            if ($streamId !== null && $row->stream_id !== null && (int) $row->stream_id !== $streamId) {
                return false;
            }

            return true;
        });
    }

    public function overview(int $yearId, int $termId, array $scope): array
    {
        $bundle = $this->bundle($yearId, $termId);
        $rows = [];

        foreach ($this->classIds($bundle, $scope) as $classId) {
            $class = $bundle['classes']->get($classId);
            if (! $class) {
                continue;
            }
            $figures = $this->classFigures($bundle, $class, $scope);
            $rows[] = [
                'class' => $class,
                'mean' => $figures['class_mean'],
                'subjects' => count($figures['subjects']),
                'graded' => $figures['graded_learners'],
                'missing' => $figures['missing'],
            ];
        }

        return $rows;
    }

    public function classReport(int $yearId, int $termId, Classes $class, array $scope): array
    {
        $bundle = $this->bundle($yearId, $termId);

        return $this->classFigures($bundle, $class, $scope);
    }

    public function subjectReport(int $yearId, int $termId, int $subjectId, array $scope): array
    {
        $bundle = $this->bundle($yearId, $termId);
        $rows = [];

        foreach ($this->classIds($bundle, $scope) as $classId) {
            if (! $this->allowsSubject($scope, $classId, $subjectId)) {
                continue;
            }
            $class = $bundle['classes']->get($classId);
            if (! $class || ! $this->subjectIsOnExam($bundle, $classId, $subjectId)) {
                continue;
            }
            $figures = $this->classFigures($bundle, $class, $scope);
            $subject = collect($figures['subjects'])->first(fn ($row) => (int) $row['id'] === $subjectId);
            $learners = [];
            foreach ($figures['learners'] as $learner) {
                $cell = collect($learner['cells'])->first(fn ($row) => (int) $row['subject_id'] === $subjectId);
                if (! $cell || ($cell['primary'] === '—' && $cell['secondary'] === '')) {
                    continue;
                }
                $learners[] = [
                    'name' => $learner['name'],
                    'admission' => $learner['admission'],
                    'student_id' => $learner['student_id'],
                    'primary' => $cell['primary'],
                    'secondary' => $cell['secondary'],
                    'position' => $cell['position'],
                ];
            }
            $rows[] = [
                'class' => $class,
                'mean' => $subject['mean'] ?? null,
                'graded' => $subject['graded'] ?? 0,
                'missing' => $subject['missing'] ?? 0,
                'learners' => $learners,
            ];
        }

        return $rows;
    }

    public function canSeeSubject(array $scope, int $subjectId, int $yearId, int $termId): bool
    {
        if ($scope['all']) {
            return true;
        }

        $bundle = $this->bundle($yearId, $termId);
        foreach ($bundle['exams'] as $exam) {
            foreach ($exam->subjects as $row) {
                if ((int) $row->subject_id === $subjectId && $this->allowsSubject($scope, (int) $row->class_id, $subjectId)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function missing(int $yearId, int $termId, array $scope): array
    {
        $bundle = $this->bundle($yearId, $termId);
        $accounted = [];
        $entries = [];

        foreach ($bundle['results'] as $result) {
            $key = $result->exam_id.'-'.$result->student_id.'-'.$result->subject_id;
            $entries[$key] = $result->entry;
            if (in_array($result->entry, [ExamMark::ENTRY_MARK, ExamMark::ENTRY_ABSENT, ExamMark::ENTRY_EXEMPT], true)) {
                $accounted[$key] = true;
            }
        }

        $rows = [];
        foreach ($bundle['exams'] as $exam) {
            foreach ($exam->subjects as $examSubject) {
                $classId = (int) $examSubject->class_id;
                $subjectId = (int) $examSubject->subject_id;
                if (! $this->allowsSubject($scope, $classId, $subjectId)) {
                    continue;
                }

                foreach ($this->enrollmentsForExamClass($bundle, $exam, $classId) as $enrollment) {
                    $key = $exam->id.'-'.$enrollment->student_id.'-'.$subjectId;
                    if (isset($accounted[$key])) {
                        continue;
                    }
                    $rows[] = [
                        'learner' => $enrollment->student?->full_name ?? 'Learner',
                        'admission' => $enrollment->student?->admission,
                        'class' => $bundle['classes']->get($classId)?->name ?? 'Class',
                        'subject' => $examSubject->subject?->name ?? 'Learning area',
                        'exam' => $exam->name,
                        'reason' => ($entries[$key] ?? null) === ExamMark::ENTRY_MISSING ? 'Missing' : 'Not approved',
                    ];
                }
            }
        }

        usort($rows, fn ($a, $b) => [$a['class'], $a['exam'], $a['subject'], $a['learner']]
            <=> [$b['class'], $b['exam'], $b['subject'], $b['learner']]);

        return [
            'total' => count($rows),
            'rows' => array_slice($rows, 0, 400),
        ];
    }

    public function learnerHistory(User $user, Student $student): array
    {
        $results = ExamResult::with(['exam', 'subject', 'schoolClass', 'term', 'academicYear', 'gradingScheme.bands'])
            ->where('student_id', $student->id)
            ->get()
            ->filter(function (ExamResult $result) use ($user) {
                $scope = $this->scope($user, (int) $result->academic_year_id);

                return $this->allowsSubject(
                    $scope,
                    (int) $result->class_id,
                    (int) $result->subject_id,
                    $result->stream_id ? (int) $result->stream_id : null
                );
            })
            ->sortBy([
                fn (ExamResult $row) => $row->academicYear?->start_date?->timestamp ?? 0,
                fn (ExamResult $row) => $row->term?->term_number ?? 0,
                fn (ExamResult $row) => $row->subject?->name ?? '',
                fn (ExamResult $row) => $row->exam?->name ?? '',
            ])
            ->values();

        $groups = [];
        foreach ($results->groupBy(fn (ExamResult $row) => $row->academic_year_id.'-'.$row->term_id) as $items) {
            $first = $items->first();
            $totals = [];
            foreach ($items->groupBy('subject_id') as $subjectItems) {
                $figure = $this->subjectFigure($subjectItems);
                if (! $figure || ! $figure['weighted']) {
                    continue;
                }
                $totals[] = [
                    'subject' => $subjectItems->first()->subject?->name ?? 'Learning area',
                    'percentage' => ExamResult::formatNumber($figure['percentage']),
                    'grade' => $figure['grade'],
                ];
            }

            $groups[] = [
                'heading' => trim(($first->academicYear?->name ?? 'Year').' · '.($first->term?->name ?? 'Term')),
                'rows' => $items->map(fn (ExamResult $row) => [
                    'class' => $row->schoolClass?->name ?? 'Class',
                    'subject' => $row->subject?->name ?? 'Learning area',
                    'exam' => $row->exam?->name ?? 'Exam',
                    'entry' => $row->isMark()
                        ? ExamResult::formatNumber($row->score).' / '.ExamResult::formatNumber($row->max_marks)
                        : (ExamMark::ENTRIES[$row->entry] ?? $row->entry),
                    'percentage' => $row->percentage !== null ? ExamResult::formatNumber($row->percentage).'%' : '—',
                    'grade' => $row->grade_label ?: '—',
                    'weight' => $row->exam_weight !== null ? ExamResult::formatNumber($row->exam_weight).'%' : '—',
                    'position' => $row->position,
                ])->all(),
                'totals' => $totals,
            ];
        }

        return $groups;
    }

    public function teacherCanOpenLearner(User $user, Student $student): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $years = ExamResult::where('student_id', $student->id)->pluck('academic_year_id')
            ->merge(StudentEnrollment::where('student_id', $student->id)->with('term')->get()->map(fn ($row) => $row->term?->academic_year_id))
            ->filter()
            ->unique();

        foreach ($years as $yearId) {
            $scope = $this->scope($user, (int) $yearId);
            $enrolled = StudentEnrollment::with('term')
                ->where('student_id', $student->id)
                ->get()
                ->contains(fn ($row) => (int) $row->term?->academic_year_id === (int) $yearId
                    && $this->allowsClass($scope, (int) $row->class_id, $row->stream_id ? (int) $row->stream_id : null));

            if ($enrolled) {
                return true;
            }

            $visible = ExamResult::where('student_id', $student->id)
                ->where('academic_year_id', $yearId)
                ->get()
                ->contains(fn (ExamResult $row) => $this->allowsSubject(
                    $scope,
                    (int) $row->class_id,
                    (int) $row->subject_id,
                    $row->stream_id ? (int) $row->stream_id : null
                ));

            if ($visible) {
                return true;
            }
        }

        return false;
    }

    public function search(User $user, int $yearId, string $term, array $scope): Collection
    {
        $like = '%'.str_replace(['%', '_'], '', $term).'%';
        $students = Student::query()
            ->where(function ($query) use ($like) {
                $query->where('full_name', 'like', $like)
                    ->orWhere('admission', 'like', $like);
            })
            ->orderBy('full_name')
            ->limit(20)
            ->get();

        if ($scope['all']) {
            return $students;
        }

        return $students->filter(fn (Student $student) => $this->teacherCanOpenLearner($user, $student))->values();
    }

    private function streamMatches($assignmentStreamId, ?int $streamId): bool
    {
        if ($streamId === null || $assignmentStreamId === null) {
            return true;
        }

        return (int) $assignmentStreamId === $streamId;
    }

    private function bundle(int $yearId, int $termId): array
    {
        $exams = Exam::with(['subjects.subject', 'classes'])
            ->where('academic_year_id', $yearId)
            ->where('term_id', $termId)
            ->where('status', '!=', Exam::STATUS_DRAFT)
            ->orderBy('name')
            ->get();

        $classIds = $exams->flatMap(fn (Exam $exam) => $exam->subjects->pluck('class_id'))->unique()->filter()->values();

        $results = ExamResult::with(['gradingScheme.bands', 'student', 'subject', 'exam'])
            ->where('academic_year_id', $yearId)
            ->where('term_id', $termId)
            ->get();

        $enrollments = StudentEnrollment::with('student')
            ->where('term_id', $termId)
            ->whereIn('class_id', $classIds->all() ?: [0])
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->get();

        return [
            'exams' => $exams,
            'results' => $results,
            'enrollments' => $enrollments,
            'classes' => Classes::whereIn('id', $classIds->all() ?: [0])->orderBy('order')->orderBy('name')->get()->keyBy('id'),
        ];
    }

    /** @return array<int, int> */
    private function classIds(array $bundle, array $scope): array
    {
        return $bundle['classes']
            ->keys()
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $this->allowsClass($scope, $id))
            ->values()
            ->all();
    }

    private function classFigures(array $bundle, Classes $class, array $scope): array
    {
        $classId = (int) $class->id;
        $subjects = [];

        foreach ($bundle['exams'] as $exam) {
            foreach ($exam->subjects as $row) {
                if ((int) $row->class_id !== $classId) {
                    continue;
                }
                if (! $this->allowsSubject($scope, $classId, (int) $row->subject_id)) {
                    continue;
                }
                $subjects[(int) $row->subject_id] = $row->subject;
            }
        }

        $subjects = collect($subjects)
            ->sortBy(fn ($subject) => mb_strtolower((string) ($subject?->name ?? '')))
            ->all();

        $results = $bundle['results']->filter(function (ExamResult $row) use ($classId, $scope, $subjects) {
            if ((int) $row->class_id !== $classId || ! isset($subjects[(int) $row->subject_id])) {
                return false;
            }

            return $this->allowsSubject($scope, $classId, (int) $row->subject_id, $row->stream_id ? (int) $row->stream_id : null);
        })->values();

        $enrollments = $bundle['enrollments']->where('class_id', $classId)->keyBy('student_id');
        $studentIds = $enrollments->keys()->merge($results->pluck('student_id'))->unique();

        $subjectPercents = [];
        $learners = [];
        $rankings = $results->isNotEmpty()
            && $results->every(fn (ExamResult $row) => $row->gradingScheme && $row->gradingScheme->allowsRankings());

        foreach ($studentIds as $studentId) {
            $enrollment = $enrollments->get($studentId);
            $student = $enrollment?->student ?? $results->first(fn (ExamResult $row) => (int) $row->student_id === (int) $studentId)?->student;
            $cells = [];
            $figures = [];

            foreach ($subjects as $subjectId => $subject) {
                $mine = $results->filter(fn (ExamResult $row) => (int) $row->student_id === (int) $studentId && (int) $row->subject_id === (int) $subjectId);
                $figure = $this->subjectFigure($mine);
                $position = $mine->count() === 1 ? $mine->first()->position : null;
                $cells[] = [
                    'subject_id' => $subjectId,
                    'primary' => $figure['grade'] ?? ($figure ? ExamResult::formatNumber($figure['percentage']).'%' : $this->entryLabel($mine)),
                    'secondary' => $figure
                        ? ExamResult::formatNumber($figure['percentage']).'%'.($figure['weighted'] ? ' combined' : '')
                        : '',
                    'position' => $position,
                    'detail' => $mine->count() > 1
                        ? $mine->map(fn (ExamResult $row) => ($row->exam?->name ?? 'Exam').' '.$this->resultBit($row))->implode(' · ')
                        : '',
                ];
                if ($figure) {
                    $figures[] = $figure['percentage'];
                    $subjectPercents[$subjectId][] = $figure['percentage'];
                }
            }

            $learners[] = [
                'student_id' => (int) $studentId,
                'name' => $student?->full_name ?? 'Learner',
                'admission' => $student?->admission,
                'cells' => $cells,
                'mean' => $figures === [] ? null : round(array_sum($figures) / count($figures), 2),
                'position' => null,
            ];
        }

        if ($rankings) {
            $ranked = collect($learners)->filter(fn ($row) => $row['mean'] !== null)->sortBy([
                fn ($row) => -1 * $row['mean'],
                fn ($row) => $row['student_id'],
            ])->values();
            $place = 0;
            $index = 0;
            $previous = null;
            $positions = [];
            foreach ($ranked as $row) {
                $index++;
                if ($previous === null || abs($row['mean'] - $previous) > 0.001) {
                    $place = $index;
                    $previous = $row['mean'];
                }
                $positions[$row['student_id']] = $place;
            }
            foreach ($learners as $i => $row) {
                $learners[$i]['position'] = $positions[$row['student_id']] ?? null;
            }
        }

        usort($learners, fn ($a, $b) => [mb_strtolower($a['name']), $a['admission']] <=> [mb_strtolower($b['name']), $b['admission']]);

        $subjectRows = [];
        $missingTotal = 0;
        foreach ($subjects as $subjectId => $subject) {
            $percents = $subjectPercents[$subjectId] ?? [];
            $missing = $this->missingForSubject($bundle, $classId, $subjectId);
            $missingTotal += $missing;
            $subjectRows[] = [
                'id' => $subjectId,
                'name' => $subject?->name ?? 'Learning area',
                'mean' => $percents === [] ? null : round(array_sum($percents) / count($percents), 2),
                'graded' => count($percents),
                'missing' => $missing,
            ];
        }

        $means = array_values(array_filter(array_column($learners, 'mean'), fn ($mean) => $mean !== null));

        return [
            'subjects' => $subjectRows,
            'learners' => $learners,
            'class_mean' => $means === [] ? null : round(array_sum($means) / count($means), 2),
            'rankings' => $rankings,
            'graded_learners' => count($means),
            'missing' => $missingTotal,
        ];
    }

    private function subjectFigure(Collection $results): ?array
    {
        $marked = $results->filter(fn (ExamResult $row) => $row->isMark() && $row->percentage !== null)->values();
        if ($marked->isEmpty()) {
            return null;
        }

        $weighted = $marked->filter(fn (ExamResult $row) => $row->exam_weight !== null && (float) $row->exam_weight > 0)->values();
        $parts = $weighted->isNotEmpty() ? $weighted : $marked;
        $percentage = $weighted->isNotEmpty()
            ? round($weighted->sum(fn (ExamResult $row) => (float) $row->percentage * (float) $row->exam_weight) / (float) $weighted->sum(fn (ExamResult $row) => (float) $row->exam_weight), 2)
            : round((float) $marked->avg('percentage'), 2);

        $schemeIds = $parts->pluck('grading_scheme_id')->filter()->unique();
        $scheme = $schemeIds->count() === 1 ? $parts->first()->gradingScheme : null;

        return [
            'percentage' => $percentage,
            'weighted' => $weighted->isNotEmpty() && $marked->count() > 1,
            'grade' => $this->grading->labelForPercentage($scheme, $percentage),
        ];
    }

    private function missingForSubject(array $bundle, int $classId, int $subjectId): int
    {
        $count = 0;
        foreach ($bundle['exams'] as $exam) {
            $onExam = $exam->subjects->contains(fn ($row) => (int) $row->class_id === $classId && (int) $row->subject_id === $subjectId);
            if (! $onExam) {
                continue;
            }
            foreach ($this->enrollmentsForExamClass($bundle, $exam, $classId) as $enrollment) {
                $result = $bundle['results']->first(fn (ExamResult $row) => (int) $row->exam_id === (int) $exam->id
                    && (int) $row->student_id === (int) $enrollment->student_id
                    && (int) $row->subject_id === $subjectId);
                if (! $result || ! in_array($result->entry, [ExamMark::ENTRY_MARK, ExamMark::ENTRY_ABSENT, ExamMark::ENTRY_EXEMPT], true)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function enrollmentsForExamClass(array $bundle, Exam $exam, int $classId): Collection
    {
        $rows = $exam->classes->where('class_id', $classId);
        $whole = $rows->contains(fn ($row) => $row->stream_id === null);
        $enrollments = $bundle['enrollments']->where('class_id', $classId);
        if ($whole || $rows->isEmpty()) {
            return $enrollments->values();
        }

        $streamIds = $rows->pluck('stream_id')->filter()->map(fn ($id) => (int) $id)->all();

        return $enrollments->filter(fn ($row) => in_array((int) $row->stream_id, $streamIds, true))->values();
    }

    private function subjectIsOnExam(array $bundle, int $classId, int $subjectId): bool
    {
        foreach ($bundle['exams'] as $exam) {
            if ($exam->subjects->contains(fn ($row) => (int) $row->class_id === $classId && (int) $row->subject_id === $subjectId)) {
                return true;
            }
        }

        return false;
    }

    private function entryLabel(Collection $results): string
    {
        if ($results->isEmpty()) {
            return '—';
        }

        $entry = $results->first()->entry;

        return ExamMark::ENTRIES[$entry] ?? '—';
    }

    private function resultBit(ExamResult $row): string
    {
        if ($row->isMark() && $row->percentage !== null) {
            return ExamResult::formatNumber($row->percentage).($row->grade_label ? ' '.$row->grade_label : '');
        }

        return ExamMark::ENTRIES[$row->entry] ?? $row->entry;
    }
}
