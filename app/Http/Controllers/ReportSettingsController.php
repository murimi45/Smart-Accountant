<?php

namespace App\Http\Controllers;

use App\Models\ReportCardSetting;
use App\Services\ReportCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportSettingsController extends Controller
{
    public function __construct(private ReportCardService $reports)
    {
    }

    public function edit()
    {
        return view('academic.reports.settings', [
            'settings' => $this->reports->settings(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'presentation' => ['required', Rule::in(array_keys(ReportCardSetting::PRESENTATIONS))],
            'fee_policy' => ['required', Rule::in(array_keys(ReportCardSetting::FEE_POLICIES))],
            'motto' => 'nullable|string|max:180',
            'headteacher_name' => 'nullable|string|max:120',
            'class_teacher_label' => 'required|string|max:60',
            'headteacher_label' => 'required|string|max:60',
        ]);

        foreach (['show_scores', 'show_grades', 'show_positions', 'show_comments', 'show_attendance', 'show_fees'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        $this->reports->settings()->update($data);

        return redirect()
            ->route('report-settings.edit')
            ->with('success', 'Report card settings saved.');
    }

    public function preview()
    {
        return view('academic.reports.preview', [
            'document' => $this->reports->sampleDocument(),
        ]);
    }

    public function previewPdf()
    {
        $pdf = Pdf::loadView('academic.reports.pdf', [
            'documents' => [$this->reports->sampleDocument()],
        ])->setPaper('a4');

        return $pdf->stream('report-card-sample.pdf');
    }
}
