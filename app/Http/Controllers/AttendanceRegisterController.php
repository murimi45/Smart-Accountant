<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\AttendanceMark;
use App\Models\AttendanceRegister;
use App\Models\Classes;
use App\Models\Term;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceRegisterController extends Controller
{
    public function __construct(private AttendanceService $attendance)
    {
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $learners = collect();
        $existing = collect();
        $register = null;

        if ($filters['class'] && $filters['term'] && $filters['date'] && $filters['session']) {
            abort_unless(
                $this->attendance->canMark($request->user(), (int) $filters['term']->academic_year_id, (int) $filters['class']->id, $filters['streamId']),
                403
            );

            $learners = $this->attendance->learners($filters['term'], (int) $filters['class']->id, $filters['streamId']);
            $register = AttendanceRegister::with('marks')
                ->where('class_id', $filters['class']->id)
                ->where('stream_key', (int) ($filters['streamId'] ?: 0))
                ->whereDate('register_date', $filters['date'])
                ->where('session', $filters['session'])
                ->first();
            $existing = $register?->marks->keyBy('student_id') ?? collect();
        }

        return view('academic.attendance.register', $this->page($filters, [
            'learners' => $learners,
            'existing' => $existing,
            'register' => $register,
            'statuses' => AttendanceMark::STATUSES,
        ]));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'term_id' => 'required|integer',
            'class_id' => 'required|integer',
            'stream_id' => 'nullable|integer',
            'register_date' => 'required|date',
            'session' => 'required|string|max:40',
            'marks' => 'required|array',
            'marks.*' => 'required|in:present,absent,late,excused',
        ]);

        $term = Term::findOrFail($data['term_id']);
        $class = Classes::findOrFail($data['class_id']);
        $streamId = ! empty($data['stream_id']) ? (int) $data['stream_id'] : null;

        abort_unless(
            $this->attendance->canMark($request->user(), (int) $term->academic_year_id, (int) $class->id, $streamId),
            403
        );

        $this->attendance->save(
            $request->user(),
            $term,
            $class,
            $streamId,
            $data['register_date'],
            $data['session'],
            $data['marks']
        );

        return redirect()
            ->route($this->routes()['index'], [
                'academic_year_id' => $term->academic_year_id,
                'term_id' => $term->id,
                'class_id' => $class->id,
                'stream_id' => $streamId,
                'date' => $data['register_date'],
                'session' => $data['session'],
            ])
            ->with('success', 'Attendance saved.');
    }

    private function filters(Request $request): array
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $yearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);
        $terms = Term::where('academic_year_id', $yearId)->orderBy('term_number')->get();
        $term = $terms->firstWhere('id', (int) $request->get('term_id'))
            ?: $terms->firstWhere('active', true)
            ?: $terms->last();

        $classes = $term
            ? $this->attendance->classesFor($request->user(), (int) $term->academic_year_id)
            : collect();
        $requestedClassId = (int) $request->get('class_id');
        $class = $classes->firstWhere('id', $requestedClassId);
        abort_if($requestedClassId && ! $class, 403);

        $streams = ($class && $term)
            ? $this->attendance->streamsFor($request->user(), (int) $term->academic_year_id, (int) $class->id)
            : collect();
        $streamId = (int) $request->get('stream_id');
        $streamId = $streams->contains('id', $streamId) ? $streamId : null;
        if ($streams->isNotEmpty() && ! $streamId) {
            $streamId = (int) $streams->first()->id;
        }

        $settings = $this->attendance->settings();
        $date = $request->get('date');
        if (! $date && $term) {
            $today = Carbon::today();
            $date = ($term->start_date && $term->end_date && $today->between($term->start_date, $term->end_date))
                ? $today->toDateString()
                : $term->start_date?->toDateString();
        }

        $session = (string) $request->get('session', '');
        if (! in_array($session, $settings->sessions ?: [], true)) {
            $session = $settings->sessions[0] ?? 'Morning';
        }

        return [
            'years' => $years,
            'yearId' => $yearId,
            'terms' => $terms,
            'term' => $term,
            'classes' => $classes,
            'class' => $class,
            'streams' => $streams,
            'streamId' => $streamId,
            'date' => $date,
            'session' => $session,
            'settings' => $settings,
        ];
    }

    private function routes(): array
    {
        $teacher = request()->routeIs('teacher.attendance.*');

        return [
            'index' => $teacher ? 'teacher.attendance.index' : 'attendance.index',
            'store' => $teacher ? 'teacher.attendance.store' : 'attendance.store',
            'settings' => $teacher ? null : 'attendance-settings.edit',
        ];
    }

    private function page(array $filters, array $data): array
    {
        return $data + $filters + [
            'layout' => request()->routeIs('teacher.attendance.*') ? 'layouts.teacher' : 'layouts.app',
            'routes' => $this->routes(),
        ];
    }
}
