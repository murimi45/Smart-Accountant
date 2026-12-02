<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamMarkSheet;
use App\Services\GradingService;
use App\Services\MarkSheetService;
use Illuminate\Http\Request;

class ExamMarksController extends Controller
{
    public function __construct(private MarkSheetService $sheets)
    {
    }

    public function index(Exam $exam)
    {
        $exam->load(['term', 'academicYear', 'markSheets.schoolClass', 'markSheets.stream', 'markSheets.subject', 'markSheets.marks']);

        $rows = $exam->markSheets->map(function (ExamMarkSheet $sheet) {
            $counts = $this->sheets->counts($sheet);

            return [
                'sheet' => $sheet,
                'entered' => $counts['entered'],
                'total' => $counts['total'],
            ];
        });

        return view('academic.exams.marks', [
            'exam' => $exam,
            'rows' => $rows,
            'hasAuthority' => auth()->user()->hasExamAuthority(),
            'canModerate' => auth()->user()->canModerateResults(),
        ]);
    }

    public function show(Exam $exam, ExamMarkSheet $sheet)
    {
        abort_unless((int) $sheet->exam_id === (int) $exam->id, 404);

        return view('marks.sheet', $this->present($exam, $sheet, 'layouts.app'));
    }

    public function review(Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $this->sheets->startReview($sheet, auth()->user());

        return back()->with('success', 'Marks are now under review.');
    }

    public function returnSheet(Request $request, Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $data = $request->validate(['reason' => 'required|string|max:1000']);
        $this->sheets->returnForCorrection($sheet, auth()->user(), $data['reason']);

        return back()->with('success', 'Marks returned for correction.');
    }

    public function approve(Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $this->sheets->approve($sheet, auth()->user());

        return back()->with('success', 'Marks approved.');
    }

    public function lock(Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $this->sheets->lock($sheet, auth()->user());

        return back()->with('success', 'Marks locked.');
    }

    public function publish(Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $this->sheets->publish($sheet, auth()->user());

        return back()->with('success', 'Marks published.');
    }

    public function reopen(Request $request, Exam $exam, ExamMarkSheet $sheet)
    {
        $this->guardExam($exam, $sheet);
        $data = $request->validate(['reason' => 'required|string|max:1000']);
        $this->sheets->reopen($sheet, auth()->user(), $data['reason']);

        return back()->with('success', 'Marks reopened for correction.');
    }

    private function guardExam(Exam $exam, ExamMarkSheet $sheet): void
    {
        abort_unless((int) $sheet->exam_id === (int) $exam->id, 404);
    }

    private function present(Exam $exam, ExamMarkSheet $sheet, string $layout): array
    {
        $exam->loadMissing(['term', 'subjects', 'classes']);
        $sheet->loadMissing(['schoolClass', 'subject', 'stream', 'marks']);
        $learners = $this->sheets->learners($exam, $sheet->class_id, $sheet->stream_id);
        $marks = $sheet->marks->keyBy('enrollment_id');
        $user = auth()->user();
        $max = $exam->defaultMaxMarks($sheet->class_id, $sheet->subject_id);
        $frozen = $exam->subjects->first(fn ($row) => (int) $row->class_id === (int) $sheet->class_id && (int) $row->subject_id === (int) $sheet->subject_id);
        if ($frozen) {
            $max = $frozen->effectiveMaxMarks();
        }

        $grades = app(GradingService::class)->sheetSummary($sheet);

        return [
            'layout' => $layout,
            'exam' => $exam,
            'sheet' => $sheet,
            'class' => $sheet->schoolClass,
            'subject' => $sheet->subject,
            'streamId' => $sheet->stream_id,
            'learners' => $learners,
            'marks' => $marks,
            'maxMarks' => $max,
            'entered' => $learners->filter(fn ($row) => ($marks->get($row->id)?->isEntered()) ?? false)->count(),
            'total' => $learners->count(),
            'missing' => $learners->reject(fn ($row) => ($marks->get($row->id)?->isEntered()) ?? false)->values(),
            'showGrades' => $grades['show'],
            'resultsByStudent' => $grades['byStudent'],
            'subjectMean' => $grades['mean'],
            'editable' => false,
            'canModerate' => $this->sheets->canModerateSheet($user, $sheet),
            'hasAuthority' => $user->hasExamAuthority(),
            'routes' => [
                'save' => null,
                'submit' => null,
                'review' => route('exams.marks.review', [$exam, $sheet]),
                'return' => route('exams.marks.return', [$exam, $sheet]),
                'approve' => route('exams.marks.approve', [$exam, $sheet]),
                'lock' => route('exams.marks.lock', [$exam, $sheet]),
                'publish' => route('exams.marks.publish', [$exam, $sheet]),
                'reopen' => route('exams.marks.reopen', [$exam, $sheet]),
            ],
        ];
    }
}
