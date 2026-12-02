<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\GradingBand;
use App\Models\GradingScheme;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GradingSchemeController extends Controller
{
    public function __construct(private GradingService $grading)
    {
    }

    public function index()
    {
        $schemes = GradingScheme::withCount(['bands', 'exams'])
            ->orderBy('kind')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('academic.grading.schemes', compact('schemes'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedScheme($request);
        $bands = $this->validatedBands($request);

        $scheme = DB::transaction(function () use ($data, $bands) {
            $scheme = GradingScheme::create($data + ['school_id' => auth()->user()->school_id]);
            $this->writeBands($scheme, $bands);
            $this->keepSingleDefault($scheme);

            return $scheme;
        });

        $this->grading->syncScheme($scheme);

        return redirect()
            ->route('grading-schemes.index')
            ->with('success', 'Grading scheme added.');
    }

    public function edit(GradingScheme $gradingScheme)
    {
        $gradingScheme->load('bands');

        return view('academic.grading.scheme-edit', [
            'scheme' => $gradingScheme,
            'lockedKind' => Exam::where('grading_scheme_id', $gradingScheme->id)->exists()
                || ExamResult::where('grading_scheme_id', $gradingScheme->id)->exists(),
        ]);
    }

    public function update(Request $request, GradingScheme $gradingScheme)
    {
        $data = $this->validatedScheme($request, $gradingScheme->id);
        $bands = $this->validatedBands($request);
        $inUse = Exam::where('grading_scheme_id', $gradingScheme->id)->exists()
            || ExamResult::where('grading_scheme_id', $gradingScheme->id)->exists();

        if ($inUse && $data['kind'] !== $gradingScheme->kind) {
            throw ValidationException::withMessages([
                'kind' => 'This scheme has already been used, so its type cannot change.',
            ]);
        }

        DB::transaction(function () use ($gradingScheme, $data, $bands) {
            $gradingScheme->update($data);
            $gradingScheme->bands()->delete();
            $this->writeBands($gradingScheme, $bands);
            $this->keepSingleDefault($gradingScheme->fresh());
        });

        $this->grading->syncScheme($gradingScheme->fresh());

        return redirect()
            ->route('grading-schemes.index')
            ->with('success', 'Grading scheme updated. Approved results were recalculated.');
    }

    public function destroy(GradingScheme $gradingScheme)
    {
        if (Exam::where('grading_scheme_id', $gradingScheme->id)->exists()
            || ExamResult::where('grading_scheme_id', $gradingScheme->id)->exists()) {
            throw ValidationException::withMessages([
                'scheme' => 'This scheme has already been used. Mark it inactive instead of deleting it.',
            ]);
        }

        $gradingScheme->delete();

        return redirect()
            ->route('grading-schemes.index')
            ->with('success', 'Grading scheme removed.');
    }

    public function seedDefaults()
    {
        $added = 0;
        $schoolId = auth()->user()->school_id;

        foreach ($this->suggested() as $suggestion) {
            $exists = GradingScheme::where('school_id', $schoolId)
                ->whereRaw('lower(name) = ?', [mb_strtolower($suggestion['name'])])
                ->exists();
            if ($exists) {
                continue;
            }

            DB::transaction(function () use ($suggestion, $schoolId) {
                $scheme = GradingScheme::create([
                    'school_id' => $schoolId,
                    'name' => $suggestion['name'],
                    'kind' => $suggestion['kind'],
                    'rankings_enabled' => false,
                    'is_default' => ! GradingScheme::where('kind', $suggestion['kind'])->where('is_default', true)->exists(),
                    'status' => GradingScheme::STATUS_ACTIVE,
                    'description' => $suggestion['description'],
                ]);
                $this->writeBands($scheme, $suggestion['bands']);
            });
            $added++;
        }

        return redirect()
            ->route('grading-schemes.index')
            ->with('success', $added > 0
                ? "{$added} suggested grading scheme(s) added. Boundaries and rankings can be changed."
                : 'Suggested grading schemes are already present.');
    }

    private function validatedScheme(Request $request, ?int $ignoreId = null): array
    {
        $schoolId = auth()->user()->school_id;

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('grading_schemes', 'name')
                    ->where('school_id', $schoolId)
                    ->whereNull('deleted_at')
                    ->ignore($ignoreId),
            ],
            'kind' => ['required', Rule::in(array_keys(GradingScheme::KINDS))],
            'description' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in([GradingScheme::STATUS_ACTIVE, GradingScheme::STATUS_INACTIVE])],
            'rankings_enabled' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        $data['rankings_enabled'] = $request->boolean('rankings_enabled');
        $data['is_default'] = $request->boolean('is_default');

        return $data;
    }

    /** @return array<int, array{label: string, min_percent: float, max_percent: float, points: ?float, remark: ?string, sort_order: int}> */
    private function validatedBands(Request $request): array
    {
        $rows = $request->input('bands', []);
        if (! is_array($rows)) {
            throw ValidationException::withMessages(['bands' => 'Add at least the grade boundaries.']);
        }

        $clean = [];
        foreach (array_values($rows) as $index => $row) {
            if (! is_array($row)) {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            $min = $row['min_percent'] ?? null;
            $max = $row['max_percent'] ?? null;
            $points = $row['points'] ?? null;
            $remark = trim((string) ($row['remark'] ?? ''));
            $blank = $label === '' && ($min === null || $min === '') && ($max === null || $max === '') && ($points === null || $points === '') && $remark === '';
            if ($blank) {
                continue;
            }
            if ($label === '' || $min === null || $min === '' || $max === null || $max === '') {
                throw ValidationException::withMessages([
                    'bands' => 'Each band needs a label, a minimum and a maximum percentage.',
                ]);
            }
            if (! is_numeric($min) || ! is_numeric($max) || (float) $min < 0 || (float) $max > 100 || (float) $min > (float) $max) {
                throw ValidationException::withMessages([
                    'bands' => "{$label} must run from a lower percentage to a higher one, between 0 and 100.",
                ]);
            }
            if ($points !== null && $points !== '' && (! is_numeric($points) || (float) $points < 0 || (float) $points > 100)) {
                throw ValidationException::withMessages([
                    'bands' => "Points for {$label} must be between 0 and 100.",
                ]);
            }

            $clean[] = [
                'label' => $label,
                'min_percent' => round((float) $min, 2),
                'max_percent' => round((float) $max, 2),
                'points' => ($points === null || $points === '') ? null : round((float) $points, 2),
                'remark' => $remark !== '' ? $remark : null,
                'sort_order' => $index,
            ];
        }

        usort($clean, fn ($a, $b) => $a['min_percent'] <=> $b['min_percent']);
        for ($i = 1, $n = count($clean); $i < $n; $i++) {
            if ($clean[$i]['min_percent'] <= $clean[$i - 1]['max_percent'] + 0.001) {
                throw ValidationException::withMessages([
                    'bands' => $clean[$i - 1]['label'].' ('.$clean[$i - 1]['min_percent'].'–'.$clean[$i - 1]['max_percent'].') overlaps '.$clean[$i]['label'].'.',
                ]);
            }
        }

        return $clean;
    }

    private function writeBands(GradingScheme $scheme, array $bands): void
    {
        foreach ($bands as $band) {
            GradingBand::create($band + [
                'school_id' => $scheme->school_id,
                'grading_scheme_id' => $scheme->id,
            ]);
        }
    }

    private function keepSingleDefault(GradingScheme $scheme): void
    {
        if (! $scheme->is_default) {
            return;
        }

        GradingScheme::where('kind', $scheme->kind)
            ->where('id', '!=', $scheme->id)
            ->update(['is_default' => false]);
    }

    private function suggested(): array
    {
        $marks = [
            ['A', 80, 100, 12, 'Excellent'],
            ['A-', 75, 79.99, 11, null],
            ['B+', 70, 74.99, 10, null],
            ['B', 65, 69.99, 9, null],
            ['B-', 60, 64.99, 8, null],
            ['C+', 55, 59.99, 7, null],
            ['C', 50, 54.99, 6, null],
            ['C-', 45, 49.99, 5, null],
            ['D+', 40, 44.99, 4, null],
            ['D', 35, 39.99, 3, null],
            ['D-', 30, 34.99, 2, null],
            ['E', 0, 29.99, 1, null],
        ];
        $cbc = [
            ['EE', 80, 100, 4, 'Exceeding expectations'],
            ['ME', 60, 79.99, 3, 'Meeting expectations'],
            ['AE', 40, 59.99, 2, 'Approaching expectations'],
            ['BE', 0, 39.99, 1, 'Below expectations'],
        ];

        $pack = function (array $rows) {
            return array_map(fn ($row, $index) => [
                'label' => $row[0],
                'min_percent' => $row[1],
                'max_percent' => $row[2],
                'points' => $row[3],
                'remark' => $row[4],
                'sort_order' => $index,
            ], $rows, array_keys($rows));
        };

        return [
            [
                'name' => 'Marks (8-4-4)',
                'kind' => GradingScheme::KIND_MARKS,
                'description' => 'Letter grades from percentage. Rankings stay off until you turn them on.',
                'bands' => $pack($marks),
            ],
            [
                'name' => 'CBC performance levels',
                'kind' => GradingScheme::KIND_CBC,
                'description' => 'Performance levels from percentage. Rankings stay off until you turn them on.',
                'bands' => $pack($cbc),
            ],
        ];
    }
}
