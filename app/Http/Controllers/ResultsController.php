<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\GradingScheme;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Services\GradingService;
use App\Services\ResultsAnalysis;
use Illuminate\Http\Request;

class ResultsController extends Controller
{
    public function __construct(
        private ResultsAnalysis $analysis,
        private GradingService $grading,
    ) {
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $scope = $this->analysis->scope($request->user(), $filters['yearId']);
        $matches = collect();
        $q = trim((string) $request->get('q', ''));

        if ($q !== '' && $filters['yearId']) {
            $matches = $this->analysis->search($request->user(), $filters['yearId'], $q, $scope);
            if ($matches->count() === 1) {
                return redirect()->route($this->routes()['learner'], $matches->first());
            }
        }

        $rows = ($filters['yearId'] && $filters['termId'])
            ? $this->analysis->overview($filters['yearId'], $filters['termId'], $scope)
            : [];

        return view('academic.results.index', $this->page($filters, [
            'rows' => $rows,
            'matches' => $matches,
            'q' => $q,
            'hasSchemes' => GradingScheme::active()->exists(),
        ]));
    }

    public function classResults(Request $request, Classes $class)
    {
        $filters = $this->filters($request);
        $scope = $this->analysis->scope($request->user(), $filters['yearId']);
        abort_unless($filters['yearId'] && $this->analysis->allowsClass($scope, (int) $class->id), 403);

        $report = $filters['termId']
            ? $this->analysis->classReport($filters['yearId'], $filters['termId'], $class, $scope)
            : ['subjects' => [], 'learners' => [], 'class_mean' => null, 'rankings' => false, 'graded_learners' => 0, 'missing' => 0];

        return view('academic.results.class', $this->page($filters, [
            'class' => $class,
            'report' => $report,
        ]));
    }

    public function subjectResults(Request $request, Subject $subject)
    {
        $filters = $this->filters($request);
        $scope = $this->analysis->scope($request->user(), $filters['yearId']);
        if (! $filters['yearId'] || ! $filters['termId'] || ! $this->analysis->canSeeSubject($scope, (int) $subject->id, $filters['yearId'], $filters['termId'])) {
            abort($request->user()->isTeacher() ? 403 : 404);
        }

        return view('academic.results.subject', $this->page($filters, [
            'subject' => $subject,
            'rows' => $this->analysis->subjectReport($filters['yearId'], $filters['termId'], (int) $subject->id, $scope),
        ]));
    }

    public function missing(Request $request)
    {
        $filters = $this->filters($request);
        $scope = $this->analysis->scope($request->user(), $filters['yearId']);
        $report = ($filters['yearId'] && $filters['termId'])
            ? $this->analysis->missing($filters['yearId'], $filters['termId'], $scope)
            : ['total' => 0, 'rows' => []];

        return view('academic.results.missing', $this->page($filters, ['report' => $report]));
    }

    public function learner(Request $request, Student $student)
    {
        abort_unless($this->analysis->teacherCanOpenLearner($request->user(), $student), 404);

        return view('academic.results.learner', $this->page($this->filters($request), [
            'student' => $student,
            'groups' => $this->analysis->learnerHistory($request->user(), $student),
        ]));
    }

    public function recalculate(Request $request)
    {
        abort_if($request->user()->isTeacher(), 403);

        $data = $request->validate([
            'academic_year_id' => 'required|integer',
            'term_id' => 'required|integer',
        ]);

        $count = $this->grading->syncTerm((int) $data['academic_year_id'], (int) $data['term_id']);

        return back()->with('success', $count === 1
            ? 'Grades recalculated for 1 register.'
            : "Grades recalculated for {$count} registers.");
    }

    private function filters(Request $request): array
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $yearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);
        $terms = Term::where('academic_year_id', $yearId)->orderBy('term_number')->get();
        $termId = (int) ($request->get('term_id') ?: $terms->firstWhere('active', true)?->id ?: $terms->last()?->id);

        return compact('years', 'yearId', 'terms', 'termId');
    }

    private function routes(): array
    {
        $teacher = request()->routeIs('teacher.results.*');

        return [
            'index' => $teacher ? 'teacher.results.index' : 'results.index',
            'class' => $teacher ? 'teacher.results.class' : 'results.class',
            'subject' => $teacher ? 'teacher.results.subject' : 'results.subject',
            'missing' => $teacher ? 'teacher.results.missing' : 'results.missing',
            'learner' => $teacher ? 'teacher.results.learner' : 'results.learner',
            'recalculate' => $teacher ? null : 'results.recalculate',
        ];
    }

    private function page(array $filters, array $data): array
    {
        return $data + $filters + [
            'layout' => request()->routeIs('teacher.results.*') ? 'layouts.teacher' : 'layouts.app',
            'routes' => $this->routes(),
        ];
    }
}
