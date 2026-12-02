<?php

namespace App\Http\Controllers;

class AcademicModulePlaceholderController extends Controller
{
    public function show(string $module)
    {
        $modules = [
            'cbc-curriculum' => [
                'title' => 'CBC Curriculum Setup',
                'description' => 'Configure learning areas, strands, sub-strands, competencies and rubrics.',
                'stage' => 'Stage 9',
            ],
            'report-settings' => [
                'title' => 'Report Card Settings',
                'description' => 'Configure CBC report templates, branding and fee-clearance publication rules.',
                'stage' => 'Stage 6',
            ],
            'attendance-settings' => [
                'title' => 'Attendance Settings',
                'description' => 'Configure attendance rules and registers for your school.',
                'stage' => 'Stage 8',
            ],
            'national-exams' => [
                'title' => 'National Examination Records',
                'description' => 'Maintain school-side KPSEA, KJSEA and KCSE candidate records.',
                'stage' => 'Stage 11',
            ],
        ];

        abort_unless(isset($modules[$module]), 404);

        return view('academic.placeholder', [
            'module' => $modules[$module],
        ]);
    }
}
