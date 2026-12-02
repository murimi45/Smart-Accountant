<?php

namespace App\Http\Controllers;

use App\Models\AssessmentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssessmentTypeController extends Controller
{
    /** Offered as a one-click starting point. Fully editable afterwards. */
    private const SUGGESTED = [
        ['name' => 'Opener', 'code' => 'OPN', 'category' => 'exam'],
        ['name' => 'Midterm', 'code' => 'MID', 'category' => 'exam'],
        ['name' => 'End Term', 'code' => 'END', 'category' => 'exam'],
        ['name' => 'CAT', 'code' => 'CAT', 'category' => 'cat'],
        ['name' => 'Project', 'code' => 'PRJ', 'category' => 'project'],
        ['name' => 'Practical', 'code' => 'PRC', 'category' => 'practical'],
        ['name' => 'CBC Assessment', 'code' => 'CBC', 'category' => 'cbc'],
    ];

    public function index()
    {
        $types = AssessmentType::withCount('exams')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('academic.exams.assessment-types', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        AssessmentType::create($data + ['school_id' => auth()->user()->school_id]);

        return redirect()
            ->route('assessment-types.index')
            ->with('success', 'Assessment type added successfully.');
    }

    public function seedDefaults()
    {
        $existing = AssessmentType::pluck('name')->map(fn ($n) => mb_strtolower($n))->all();
        $added = 0;

        foreach (self::SUGGESTED as $i => $row) {
            if (in_array(mb_strtolower($row['name']), $existing, true)) {
                continue;
            }

            AssessmentType::create($row + [
                'school_id' => auth()->user()->school_id,
                'status' => AssessmentType::STATUS_ACTIVE,
                'sort_order' => $i + 1,
            ]);
            $added++;
        }

        return redirect()
            ->route('assessment-types.index')
            ->with('success', $added > 0
                ? "{$added} suggested assessment type(s) added. You can rename or remove them."
                : 'All suggested assessment types already exist.');
    }

    public function edit(AssessmentType $assessmentType)
    {
        return view('academic.exams.assessment-type-edit', compact('assessmentType'));
    }

    public function update(Request $request, AssessmentType $assessmentType)
    {
        $data = $this->validated($request, $assessmentType->id);

        $assessmentType->update($data);

        return redirect()
            ->route('assessment-types.index')
            ->with('success', 'Assessment type updated successfully.');
    }

    public function destroy(AssessmentType $assessmentType)
    {
        if ($assessmentType->exams()->exists()) {
            throw ValidationException::withMessages([
                'assessment_type' => 'This assessment type is used by existing exams. Mark it inactive instead of deleting it.',
            ]);
        }

        $assessmentType->delete();

        return redirect()
            ->route('assessment-types.index')
            ->with('success', 'Assessment type removed.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $schoolId = auth()->user()->school_id;

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('assessment_types', 'name')
                    ->where('school_id', $schoolId)
                    ->whereNull('deleted_at')
                    ->ignore($ignoreId),
            ],
            'code' => 'nullable|string|max:30',
            'category' => ['required', Rule::in(array_keys(AssessmentType::CATEGORIES))],
            'description' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in([AssessmentType::STATUS_ACTIVE, AssessmentType::STATUS_INACTIVE])],
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        if ($ignoreId === null) {
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        } elseif (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = (int) $data['sort_order'];
        }

        return $data;
    }
}
