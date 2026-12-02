<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\ClassTeacher;
use App\Models\Exam;
use App\Models\ExamMarkSheet;
use App\Models\Subject;
use App\Models\TeacherSubjectAssignment;
use App\Services\GradingService;
use App\Services\MarkSheetService;
use Illuminate\Http\Request;

class MarksController extends Controller
{
    public function __construct(private MarkSheetService $sheets)
    {
    }

    public function index()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $rows = collect();
        $review = collect();

        if ($teacher) {
            $assignments = TeacherSubjectAssignment::with(['subject', 'schoolClass', 'stream'])
                ->where('teacher_id', $teacher->id)
                ->get();

            $exams = Exam::with(['assessmentType', 'term', 'classes', 'subjects', 'markSheets'])
                ->where('status', '!=', Exam::STATUS_DRAFT)
                ->whereIn('academic_year_id', $assignments->pluck('academic_year_id')->unique())
                ->orderByDesc('marks_open_date')
                ->get();

            foreach ($exams as $exam) {
                foreach ($assignments as $assignment) {
                    if ((int) $assignment->academic_year_id !== (int) $exam->academic_year_id) {
                        continue;
                    }
                    if ($assignment->term_id && (int) $assignment->term_id !== (int) $exam->term_id) {
                        continue;
                    }
                    if (! $exam->includesSubject((int) $assignment->class_id, (int) $assignment->subject_id)) {
                        continue;
                    }
                    if (! $exam->includesClassStream((int) $assignment->class_id, $assignment->stream_id ? (int) $assignment->stream_id : null)) {
                        continue;
                    }

                    $sheet = $exam->markSheets->first(fn ($row) => (int) $row->class_id === (int) $assignment->class_id
                        && (int) $row->subject_id === (int) $assignment->subject_id
                        && (int) $row->stream_scope === (int) ($assignment->stream_id ?: 0));

                    $rows->push([
                        'exam' => $exam,
                        'assignment' => $assignment,
                        'sheet' => $sheet,
                    ]);
                }
            }

            $posts = ClassTeacher::where('teacher_id', $teacher->id)->get();
            if ($posts->isNotEmpty() || $user->can_moderate || $user->is_headteacher || $teacher->canModerateResults()) {
                $review = ExamMarkSheet::with(['exam', 'schoolClass', 'stream', 'subject'])
                    ->whereIn('status', [ExamMarkSheet::STATUS_SUBMITTED, ExamMarkSheet::STATUS_UNDER_REVIEW])
                    ->get()
                    ->filter(fn (ExamMarkSheet $sheet) => $this->sheets->canModerateSheet($user, $sheet))
                    ->values();
            }
        }

        return view('teacher.marks.index', compact('rows', 'review'));
    }

    public function show(Exam $exam, Classes $class, Subject $subject, Request $request)
    {
        $streamId = $request->filled('stream') ? (int) $request->query('stream') : null;
        $user = auth()->user();
        $assigned = $this->sheets->teacherIsAssigned($user, $exam, $class->id, $subject->id, $streamId);
        $sheet = $this->sheets->findSheet($exam, $class->id, $subject->id, $streamId);

        if (! $exam->includesSubject($class->id, $subject->id) || ! $exam->includesClassStream($class->id, $streamId)) {
            abort(404);
        }

        if (! $assigned && ! ($sheet && $this->sheets->canModerateSheet($user, $sheet))) {
            abort(403, 'You are not assigned to this class and learning area.');
        }

        if ($assigned && $exam->acceptsMarks() && (! $sheet || $sheet->isEditable())) {
            $sheet = $sheet ?: $this->sheets->findOrCreate($exam, $class->id, $subject->id, $streamId);
        }

        return view('marks.sheet', $this->sheetView($exam, $sheet, $class, $subject, $streamId, 'layouts.teacher'));
    }

    public function update(Request $request, ExamMarkSheet $sheet)
    {
        $this->sheets->save($sheet, auth()->user(), $request->input('entries', []));

        return back()->with('success', 'Draft saved.');
    }

    public function submit(Request $request, ExamMarkSheet $sheet)
    {
        $this->sheets->submit($sheet, auth()->user(), $request->input('entries', []));

        return back()->with('success', 'Marks submitted for review.');
    }

    public function review(ExamMarkSheet $sheet)
    {
        $this->sheets->startReview($sheet, auth()->user());

        return back()->with('success', 'Marks are now under review.');
    }

    public function returnSheet(Request $request, ExamMarkSheet $sheet)
    {
        $data = $request->validate(['reason' => 'required|string|max:1000']);
        $this->sheets->returnForCorrection($sheet, auth()->user(), $data['reason']);

        return back()->with('success', 'Marks returned for correction.');
    }

    public function approve(ExamMarkSheet $sheet)
    {
        $this->sheets->approve($sheet, auth()->user());

        return back()->with('success', 'Marks approved.');
    }

    public function lock(ExamMarkSheet $sheet)
    {
        $this->sheets->lock($sheet, auth()->user());

        return back()->with('success', 'Marks locked.');
    }

    public function publish(ExamMarkSheet $sheet)
    {
        $this->sheets->publish($sheet, auth()->user());

        return back()->with('success', 'Marks published.');
    }

    public function reopen(Request $request, ExamMarkSheet $sheet)
    {
        $data = $request->validate(['reason' => 'required|string|max:1000']);
        $this->sheets->reopen($sheet, auth()->user(), $data['reason']);

        return back()->with('success', 'Marks reopened for correction.');
    }

    private function sheetView(Exam $exam, ?ExamMarkSheet $sheet, Classes $class, Subject $subject, ?int $streamId, string $layout): array
    {
        $exam->loadMissing(['term', 'subjects', 'classes']);
        $learners = $this->sheets->learners($exam, $class->id, $streamId);
        $marks = $sheet ? $sheet->marks->keyBy('enrollment_id') : collect();
        $user = auth()->user();
        $max = $exam->defaultMaxMarks($class->id, $subject->id);
        $frozen = $exam->subjects->first(fn ($row) => (int) $row->class_id === $class->id && (int) $row->subject_id === $subject->id);
        if ($frozen) {
            $max = $frozen->effectiveMaxMarks();
        }

        $entered = $learners->filter(fn ($row) => ($marks->get($row->id)?->isEntered()) ?? false)->count();
        $grades = app(GradingService::class)->sheetSummary($sheet);

        return [
            'layout' => $layout,
            'exam' => $exam,
            'sheet' => $sheet,
            'class' => $class,
            'subject' => $subject,
            'streamId' => $streamId,
            'learners' => $learners,
            'marks' => $marks,
            'maxMarks' => $max,
            'entered' => $entered,
            'total' => $learners->count(),
            'missing' => $learners->reject(fn ($row) => ($marks->get($row->id)?->isEntered()) ?? false)->values(),
            'showGrades' => $grades['show'],
            'resultsByStudent' => $grades['byStudent'],
            'subjectMean' => $grades['mean'],
            'editable' => $sheet
                && $sheet->isEditable()
                && $exam->acceptsMarks()
                && $this->sheets->teacherIsAssigned($user, $exam, $class->id, $subject->id, $streamId),
            'canModerate' => $sheet ? $this->sheets->canModerateSheet($user, $sheet) : false,
            'hasAuthority' => $user->hasExamAuthority(),
            'routes' => $sheet ? [
                'save' => route('teacher.marks.update', $sheet),
                'submit' => route('teacher.marks.submit', $sheet),
                'review' => route('teacher.marks.review', $sheet),
                'return' => route('teacher.marks.return', $sheet),
                'approve' => route('teacher.marks.approve', $sheet),
                'lock' => route('teacher.marks.lock', $sheet),
                'publish' => route('teacher.marks.publish', $sheet),
                'reopen' => route('teacher.marks.reopen', $sheet),
            ] : [],
        ];
    }
}
