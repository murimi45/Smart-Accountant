<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\AssessmentType;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\GradingScheme;
use App\Models\Stream;
use App\Models\Term;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $selectedYearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);

        $terms = Term::where('academic_year_id', $selectedYearId)->orderBy('term_number')->get();
        $types = AssessmentType::orderBy('sort_order')->orderBy('name')->get();

        $exams = Exam::with(['assessmentType', 'term', 'academicYear'])
            ->withCount(['classes', 'subjects'])
            ->when($selectedYearId, fn ($q) => $q->where('academic_year_id', $selectedYearId))
            ->when($request->get('term_id'), fn ($q, $v) => $q->where('term_id', $v))
            ->when($request->get('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->get('assessment_type_id'), fn ($q, $v) => $q->where('assessment_type_id', $v))
            ->orderByDesc('marks_open_date')
            ->orderByDesc('id')
            ->get();

        return view('academic.exams.index', compact('years', 'selectedYearId', 'terms', 'types', 'exams'));
    }

    public function create()
    {
        return view('academic.exams.form', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validatedCore($request);

        $exam = Exam::create($data + [
            'school_id' => auth()->user()->school_id,
            'status' => Exam::STATUS_DRAFT,
        ]);

        return redirect()
            ->route('exams.show', $exam)
            ->with('success', 'Exam created as a draft. Now choose the classes and learning areas that sit it.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['assessmentType', 'academicYear', 'term', 'classes.stream', 'subjects.subject', 'markSheets.subject', 'markSheets.schoolClass', 'markSheets.stream']);

        $user = auth()->user();

        return view('academic.exams.show', [
            'exam' => $exam,
            'classBlocks' => $this->classBlocks($exam),
            'changes' => $exam->statusChanges()->with('user')->get(),
            'hasAuthority' => $user->hasExamAuthority(),
            'weightTotal' => $this->termWeightTotal($exam),
            'gradingScheme' => app(GradingService::class)->schemeFor($exam),
        ]);
    }

    public function edit(Exam $exam)
    {
        if (! $exam->canEditDetails()) {
            return redirect()
                ->route('exams.show', $exam)
                ->withErrors(['workflow' => $exam->isPublished()
                    ? 'A published exam cannot be edited. Unpublish it first (authorised users only).'
                    : 'This exam belongs to a closed academic year and is locked.']);
        }

        return view('academic.exams.form', $this->formData($exam));
    }

    public function update(Request $request, Exam $exam)
    {
        if (! $exam->canEditDetails()) {
            throw ValidationException::withMessages([
                'workflow' => 'This exam can no longer be edited.',
            ]);
        }

        if ($exam->canEditCoreFields()) {
            $data = $this->validatedCore($request, $exam);
        } else {
            // Open / closed: only descriptive fields and weight. Dates go through the audited window change.
            $data = $request->validate([
                'name' => $this->nameRules($request, $exam->academic_year_id, $exam->term_id, $exam->id),
                'description' => 'nullable|string|max:1000',
                'weight' => 'nullable|integer|min:0|max:100',
                'grading_scheme_id' => ['nullable', Rule::exists('grading_schemes', 'id')->where(fn ($query) => $query->where('school_id', auth()->user()->school_id)->whereNull('deleted_at'))],
            ]);
            $data['weight'] = $this->normaliseWeight($data['weight'] ?? null);
            if (array_key_exists('grading_scheme_id', $data)) {
                $data['grading_scheme_id'] = $data['grading_scheme_id'] ?: null;
            }
        }

        $exam->update($data);
        app(GradingService::class)->syncExam($exam->fresh());

        return redirect()
            ->route('exams.show', $exam)
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        if (! $exam->canBeDeleted()) {
            throw ValidationException::withMessages([
                'workflow' => 'Only a draft exam without marks can be deleted. Close or unpublish it instead.',
            ]);
        }

        $exam->delete();

        return redirect()
            ->route('exams.index', ['academic_year_id' => $exam->academic_year_id])
            ->with('success', 'Draft exam deleted.');
    }

    // ── Helpers ──────────────────────────────────────────────────

    private function formData(?Exam $exam = null): array
    {
        return [
            'exam' => $exam,
            'years' => AcademicYear::open()->orderByDesc('start_date')->get(),
            'terms' => Term::orderBy('term_number')->get(),
            'types' => AssessmentType::active()->orderBy('sort_order')->orderBy('name')->get(),
            'schemes' => GradingScheme::active()->orderBy('kind')->orderBy('name')->get(),
            'currentYearId' => AcademicYear::current()?->id,
        ];
    }

    private function validatedCore(Request $request, ?Exam $exam = null): array
    {
        $yearId = (int) $request->input('academic_year_id');
        $termId = (int) $request->input('term_id');

        $data = $request->validate([
            'assessment_type_id' => ['required', Rule::exists('assessment_types', 'id')
                ->where('school_id', auth()->user()->school_id)
                ->where('status', AssessmentType::STATUS_ACTIVE)
                ->whereNull('deleted_at')],
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_id' => 'required|exists:terms,id',
            'name' => $this->nameRules($request, $yearId, $termId, $exam?->id),
            'description' => 'nullable|string|max:1000',
            'marks_open_date' => 'nullable|date',
            'marks_close_date' => 'nullable|date|after_or_equal:marks_open_date',
            'weight' => 'nullable|integer|min:0|max:100',
            'grading_scheme_id' => ['nullable', Rule::exists('grading_schemes', 'id')->where(fn ($query) => $query->where('school_id', auth()->user()->school_id)->whereNull('deleted_at'))],
        ]);

        $year = AcademicYear::findOrFail($data['academic_year_id']);
        if ($year->isClosed()) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Cannot configure exams in a closed academic year.',
            ]);
        }

        $term = Term::findOrFail($data['term_id']);
        if ((int) $term->academic_year_id !== (int) $year->id) {
            throw ValidationException::withMessages([
                'term_id' => 'The selected term does not belong to the chosen academic year.',
            ]);
        }

        $data['weight'] = $this->normaliseWeight($data['weight'] ?? null);
        if (array_key_exists('grading_scheme_id', $data)) {
            $data['grading_scheme_id'] = $data['grading_scheme_id'] ?: null;
        }

        return $data;
    }

    private function nameRules(Request $request, int $yearId, int $termId, ?int $ignoreId): array
    {
        return [
            'required', 'string', 'max:150',
            Rule::unique('exams', 'name')
                ->where('school_id', auth()->user()->school_id)
                ->where('academic_year_id', $yearId)
                ->where('term_id', $termId)
                ->ignore($ignoreId),
        ];
    }

    /** Weight is optional. Blank means "no weighting"; it is never forced to total 100. */
    private function normaliseWeight($value): ?string
    {
        return ($value === null || $value === '') ? null : (string) $value;
    }

    /** Informational only: sum of weights set on this term's exams. */
    private function termWeightTotal(Exam $exam): array
    {
        $weighted = Exam::where('academic_year_id', $exam->academic_year_id)
            ->where('term_id', $exam->term_id)
            ->whereNotNull('weight')
            ->get(['id', 'weight']);

        return [
            'count' => $weighted->count(),
            'total' => (float) $weighted->sum('weight'),
        ];
    }

    /**
     * One block per class that has Stage 2 allocations for this exam's academic year,
     * with its learning areas, default max marks and what is currently selected.
     */
    private function classBlocks(Exam $exam): array
    {
        $allocations = ClassSubject::with(['subject', 'schoolClass'])
            ->where('academic_year_id', $exam->academic_year_id)
            ->get()
            ->groupBy('class_id');

        $streams = Stream::orderBy('name')->get()->groupBy('class_id');

        $selectedClassIds = $exam->classes->pluck('class_id')->unique()->all();
        $examSubjects = $exam->subjects->groupBy('class_id');

        $blocks = [];

        foreach ($allocations as $classId => $rows) {
            $class = $rows->first()->schoolClass;
            if (! $class) {
                continue;
            }

            $subjects = $rows->unique('subject_id')
                ->filter(fn ($r) => $r->subject !== null)
                ->sortBy(fn ($r) => [$r->subject->sort_order, $r->subject->name])
                ->map(function ($r) use ($rows, $examSubjects, $classId) {
                    // Prefer the class-wide allocation for the default
                    $preferred = $rows->where('subject_id', $r->subject_id)->sortBy(fn ($x) => $x->stream_id === null ? 0 : 1)->first();
                    $selected = optional($examSubjects->get($classId))->firstWhere('subject_id', $r->subject_id);

                    return [
                        'id' => $r->subject_id,
                        'name' => $r->subject->name,
                        'default_max' => $preferred->effectiveMaxMarks(),
                        'selected' => $selected !== null,
                        'max_marks' => $selected?->max_marks,
                    ];
                })
                ->values()
                ->all();

            $examClassRows = $exam->classes->where('class_id', $classId);

            $blocks[] = [
                'id' => (int) $classId,
                'name' => $class->name,
                'order' => $class->order ?? 0,
                'selected' => in_array((int) $classId, array_map('intval', $selectedClassIds), true),
                'streams' => ($streams->get($classId) ?? collect())->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'selected' => $examClassRows->contains(fn ($r) => (int) $r->stream_id === (int) $s->id),
                ])->values()->all(),
                'subjects' => $subjects,
            ];
        }

        usort($blocks, fn ($a, $b) => [$a['order'], $a['name']] <=> [$b['order'], $b['name']]);

        return $blocks;
    }
}
