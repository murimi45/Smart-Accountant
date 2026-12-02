<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceSettingsController extends Controller
{
    public function __construct(private AttendanceService $attendance)
    {
    }

    public function edit()
    {
        return view('academic.attendance.settings', [
            'settings' => $this->attendance->settings(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'sessions_text' => 'required|string|max:500',
            'school_days' => 'required|array|min:1',
            'school_days.*' => ['integer', Rule::in(array_keys(AttendanceSetting::DAYS))],
            'required_days' => 'nullable|integer|min:1|max:200',
            'late_counts_as' => ['required', Rule::in(array_keys(AttendanceSetting::LATE_RULES))],
        ]);

        $sessions = [];
        foreach (preg_split('/\r\n|\r|\n/', $data['sessions_text']) as $line) {
            $line = trim($line);
            if ($line !== '' && ! in_array($line, $sessions, true)) {
                $sessions[] = mb_substr($line, 0, 40);
            }
        }

        if ($sessions === []) {
            return back()->withErrors(['sessions_text' => 'Add at least one session, such as Morning.'])->withInput();
        }

        if (count($sessions) > 6) {
            return back()->withErrors(['sessions_text' => 'Use at most six sessions.'])->withInput();
        }

        $this->attendance->settings()->update([
            'sessions' => $sessions,
            'school_days' => array_values(array_unique(array_map('intval', $data['school_days']))),
            'required_days' => $data['required_days'] ?: null,
            'late_counts_as' => $data['late_counts_as'],
        ]);

        return redirect()
            ->route('attendance-settings.edit')
            ->with('success', 'Attendance settings saved.');
    }
}
