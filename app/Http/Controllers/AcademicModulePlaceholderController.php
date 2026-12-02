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
