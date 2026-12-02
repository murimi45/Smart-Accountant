<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Services\ExamWorkflow;
use Illuminate\Http\Request;

class ExamWorkflowController extends Controller
{
    public function __construct(private ExamWorkflow $workflow)
    {
    }

    public function open(Exam $exam)
    {
        $this->workflow->open($exam, auth()->user());

        return $this->done($exam, 'Exam opened. Teachers can enter marks within the marks window.');
    }

    public function close(Exam $exam)
    {
        $this->workflow->close($exam, auth()->user());

        return $this->done($exam, 'Exam closed. Teachers can no longer change marks.');
    }

    public function publish(Exam $exam)
    {
        $this->workflow->publish($exam, auth()->user());

        return $this->done($exam, 'Exam results published.');
    }

    public function reopen(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:1000',
            'marks_open_date' => 'nullable|date',
            'marks_close_date' => 'required|date',
        ]);

        $this->workflow->reopen(
            $exam,
            auth()->user(),
            $data['reason'],
            $data['marks_open_date'] ?? null,
            $data['marks_close_date']
        );

        return $this->done($exam, 'Exam reopened with a new marks window. The change was recorded.');
    }

    public function unpublish(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $this->workflow->unpublish($exam, auth()->user(), $data['reason']);

        return $this->done($exam, 'Exam unpublished and returned to Closed. The change was recorded.');
    }

    public function window(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:1000',
            'marks_open_date' => 'nullable|date',
            'marks_close_date' => 'required|date',
        ]);

        $this->workflow->changeWindow(
            $exam,
            auth()->user(),
            $data['reason'],
            $data['marks_open_date'] ?? null,
            $data['marks_close_date']
        );

        return $this->done($exam, 'Marks window updated. The change was recorded.');
    }

    private function done(Exam $exam, string $message)
    {
        return redirect()->route('exams.show', $exam)->with('success', $message);
    }
}
