<?php

namespace App\Http\Controllers;

use App\Services\ReportCardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolSettingsController extends Controller
{
    public function __construct(private ReportCardService $reports)
    {
    }

    public function edit()
    {
        $school = auth()->user()->school;

        return view('settings.school', [
            'school' => $school,
            'motto' => $this->reports->settings()->motto,
        ]);
    }

    public function update(Request $request)
    {
        $school = auth()->user()->school;

        $data = $request->validate([
            'school_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:schools,email,'.$school->id,
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string|max:1000',
            'motto' => 'nullable|string|max:180',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'remove_logo' => 'sometimes|boolean',
        ]);

        if ($request->boolean('remove_logo') && $school->logo_path) {
            Storage::disk('public')->delete($school->logo_path);
            $school->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            if ($school->logo_path) {
                Storage::disk('public')->delete($school->logo_path);
            }
            $school->logo_path = $request->file('logo')->store('schools/'.$school->id, 'public');
        }

        $school->fill([
            'school_name' => $data['school_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
        ])->save();

        $this->reports->settings()->update([
            'motto' => $data['motto'] ?? null,
        ]);

        return redirect()
            ->route('settings.school')
            ->with('success', 'School profile saved.');
    }
}
