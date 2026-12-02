<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamMarkSheet;
use App\Models\ExamResult;
use App\Models\GradingBand;
use App\Models\GradingScheme;
use Illuminate\Support\Collection;

class GradingService
{
    public function schemeFor(Exam $exam): ?GradingScheme
    {
        $exam->loadMissing('assessmentType');

        if ($exam->grading_scheme_id) {
            $chosen = GradingScheme::with('bands')->find($exam->grading_scheme_id);
            if ($chosen) {
                return $chosen;
            }
        }

        $prefer = $exam->assessmentType?->category === 'cbc'
            ? GradingScheme::KIND_CBC
            : GradingScheme::KIND_MARKS;

        return GradingScheme::with('bands')->active()->where('kind', $prefer)->where('is_default', true)->first()
            ?? GradingScheme::with('bands')->active()->where('kind', $prefer)->orderBy('id')->first();
    }

    public function bandFor(?GradingScheme $scheme, float $percentage): ?GradingBand
    {
        if (! $scheme) {
            return null;
        }

        $bands = $scheme->relationLoaded('bands')
            ? $scheme->bands
            : $scheme->bands()->get();

        return $bands
            ->sortByDesc(fn (GradingBand $band) => (float) $band->min_percent)
            ->first(function (GradingBand $band) use ($percentage) {
                return $percentage + 0.0001 >= (float) $band->min_percent
                    && $percentage - 0.0001 <= (float) $band->max_percent;
            });
    }

    public function labelForPercentage(?GradingScheme $scheme, float $percentage): ?string
    {
        return $this->bandFor($scheme, $percentage)?->label;
    }

    /** Rebuild stored grades for every approved register in a term. */
    public function syncTerm(int $yearId, int $termId): int
    {
        $count = 0;

        Exam::where('academic_year_id', $yearId)
            ->where('term_id', $termId)
            ->orderBy('id')
            ->get()
            ->each(function (Exam $exam) use (&$count) {
                $count += $this->syncExam($exam);
            });

        return $count;
    }

    public function syncExam(Exam $exam): int
    {
        $count = 0;

        ExamMarkSheet::where('exam_id', $exam->id)
            ->whereIn('status', ExamMarkSheet::GRADED_STATUSES)
            ->orderBy('id')
            ->get()
            ->each(function (ExamMarkSheet $sheet) use (&$count) {
                $this->syncSheet($sheet);
                $count++;
            });

        return $count;
    }

    /** Rebuild every approved register that currently resolves to this scheme. */
    public function syncScheme(GradingScheme $scheme): void
    {
        Exam::with('assessmentType')
            ->where(function ($query) use ($scheme) {
                $query->where('grading_scheme_id', $scheme->id);
                if ($scheme->is_default && $scheme->isActive()) {
                    $query->orWhereNull('grading_scheme_id');
                }
            })
            ->orderBy('id')
            ->get()
            ->each(function (Exam $exam) use ($scheme) {
                $resolved = $this->schemeFor($exam);
                if ($resolved && (int) $resolved->id === (int) $scheme->id) {
                    $this->syncExam($exam);
                }
            });
    }

    public function syncSheet(ExamMarkSheet $sheet): void
    {
        $sheet->loadMissing(['exam.assessmentType', 'exam.subjects', 'marks']);
        $exam = $sheet->exam;

        if (! $exam || ! $sheet->isGraded()) {
            ExamResult::where('exam_mark_sheet_id', $sheet->id)->delete();
            if ($exam) {
                $this->assignPositions($sheet);
            }

            return;
        }

        $scheme = $this->schemeFor($exam);
        $max = $this->maxMarks($exam, $sheet);
        $weight = $exam->weight !== null ? (float) $exam->weight : null;
        $kept = [];

        foreach ($sheet->marks as $mark) {
            $percentage = null;
            $band = null;

            if ($mark->entry === ExamMark::ENTRY_MARK && $mark->score !== null && $max > 0) {
                $percentage = round(((float) $mark->score / $max) * 100, 2);
                $band = $this->bandFor($scheme, $percentage);
            }

            $result = ExamResult::updateOrCreate(
                [
                    'exam_mark_sheet_id' => $sheet->id,
                    'student_id' => $mark->student_id,
                ],
                [
                    'school_id' => $sheet->school_id,
                    'exam_id' => $sheet->exam_id,
                    'exam_mark_id' => $mark->id,
                    'academic_year_id' => $exam->academic_year_id,
                    'term_id' => $exam->term_id,
                    'class_id' => $sheet->class_id,
                    'stream_id' => $sheet->stream_id,
                    'subject_id' => $sheet->subject_id,
                    'enrollment_id' => $mark->enrollment_id,
                    'grading_scheme_id' => $scheme?->id,
                    'scheme_kind' => $scheme?->kind,
                    'entry' => $mark->entry,
                    'score' => $mark->score,
                    'max_marks' => $max,
                    'percentage' => $percentage,
                    'grade_label' => $band?->label,
                    'grade_points' => $band?->points,
                    'grade_remark' => $band?->remark,
                    'exam_weight' => $weight,
                    'weighted_score' => ($percentage !== null && $weight !== null)
                        ? round($percentage * $weight / 100, 2)
                        : null,
                    'computed_at' => now(),
                ]
            );

            $kept[] = $result->id;
        }

        ExamResult::where('exam_mark_sheet_id', $sheet->id)
            ->when($kept !== [], fn ($query) => $query->whereNotIn('id', $kept))
            ->delete();

        $this->assignPositions($sheet);
    }

    /** @return array{show: bool, byStudent: Collection, mean: ?float} */
    public function sheetSummary(?ExamMarkSheet $sheet): array
    {
        if (! $sheet || ! $sheet->isGraded()) {
            return ['show' => false, 'byStudent' => collect(), 'mean' => null];
        }

        $results = ExamResult::where('exam_mark_sheet_id', $sheet->id)->get();
        $marked = $results->filter(fn (ExamResult $row) => $row->isMark() && $row->percentage !== null);

        return [
            'show' => true,
            'byStudent' => $results->keyBy('student_id'),
            'mean' => $marked->isEmpty() ? null : round((float) $marked->avg('percentage'), 2),
        ];
    }

    private function maxMarks(Exam $exam, ExamMarkSheet $sheet): float
    {
        $frozen = $exam->subjects->first(fn ($row) => (int) $row->class_id === (int) $sheet->class_id
            && (int) $row->subject_id === (int) $sheet->subject_id);

        if ($frozen) {
            return (float) $frozen->effectiveMaxMarks();
        }

        return $exam->defaultMaxMarks($sheet->class_id, $sheet->subject_id);
    }

    private function assignPositions(ExamMarkSheet $sheet): void
    {
        $sheet->loadMissing('exam.assessmentType');
        $rows = ExamResult::where('exam_id', $sheet->exam_id)
            ->where('class_id', $sheet->class_id)
            ->where('subject_id', $sheet->subject_id)
            ->where('stream_id', $sheet->stream_id)
            ->orderByDesc('percentage')
            ->orderBy('student_id')
            ->get();

        $scheme = $sheet->exam ? $this->schemeFor($sheet->exam) : null;

        if (! $scheme || ! $scheme->allowsRankings()) {
            ExamResult::whereIn('id', $rows->pluck('id'))
                ->whereNotNull('position')
                ->update(['position' => null]);

            return;
        }

        $place = 0;
        $index = 0;
        $previous = null;

        foreach ($rows as $row) {
            if (! $row->isMark() || $row->percentage === null) {
                if ($row->position !== null) {
                    $row->update(['position' => null]);
                }
                continue;
            }

            $index++;
            $percentage = (float) $row->percentage;
            if ($previous === null || abs($percentage - $previous) > 0.001) {
                $place = $index;
                $previous = $percentage;
            }

            if ((int) $row->position !== $place) {
                $row->update(['position' => $place]);
            }
        }
    }
}
