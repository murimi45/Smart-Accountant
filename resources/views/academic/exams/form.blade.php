@extends('layouts.app')
@section('main')

@php
    $editing = $exam !== null;
    $coreLocked = $editing && ! $exam->canEditCoreFields();
    $backUrl = $editing ? route('exams.show', $exam) : route('exams.index');
    $selectedYear = old('academic_year_id', $exam->academic_year_id ?? $currentYearId);
@endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">{{ $editing ? 'Edit Exam' : 'Create Exam' }}</h4>
                <p class="text-muted mb-0">
                    {{ $editing ? 'Update exam details' : 'A specific occurrence of an assessment type, for example End Term 2 Examination' }}
                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ $backUrl }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    @if($types->isEmpty() && ! $editing)
        <div class="notice notice-warning mb-4">
            <i class="fa fa-exclamation-triangle me-2"></i>
            You have no active assessment types yet.
            <a href="{{ route('assessment-types.index') }}">Add assessment types</a> before creating an exam.
        </div>
    @endif

    @if($coreLocked)
        <div class="notice notice-info mb-4">
            <i class="fa fa-lock me-2"></i>
            Type, academic year, term and marks window are fixed once an exam leaves Draft.
            To change the marks window, use <strong>Change marks window</strong> on the exam page
            (authorised users only, with a recorded reason).
        </div>
    @endif

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-file-text-o me-2"></i>{{ $editing ? 'Exam Details' : 'New Exam' }}
            </h5>
        </div>

        <div class="card-body form-body roomy">
            <form method="POST" action="{{ $editing ? route('exams.update', $exam) : route('exams.store') }}">
                @csrf
                @if($editing) @method('PUT') @endif

                {{-- Basics --}}
                <div class="form-section">
                    <div class="section-title">Basic details</div>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Exam name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                   value="{{ old('name', $exam->name ?? '') }}"
                                   placeholder="e.g. End Term 2 Examination 2026">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Assessment type <span class="text-danger">*</span></label>
                            <select name="assessment_type_id" class="form-select" required @disabled($coreLocked)>
                                <option value="">Select type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" @selected(old('assessment_type_id', $exam->assessment_type_id ?? '') == $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                                @if($coreLocked && $exam->assessmentType && $types->where('id', $exam->assessment_type_id)->isEmpty())
                                    <option value="{{ $exam->assessment_type_id }}" selected>{{ $exam->assessmentType->name }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Academic year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" id="exam_year" class="form-select" required @disabled($coreLocked)>
                                @foreach($years as $year)
                                    <option value="{{ $year->id }}" @selected((int) $selectedYear === (int) $year->id)>{{ $year->name }}</option>
                                @endforeach
                                @if($coreLocked && $years->where('id', $exam->academic_year_id)->isEmpty())
                                    <option value="{{ $exam->academic_year_id }}" selected>{{ $exam->academicYear?->name }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Term <span class="text-danger">*</span></label>
                            <select name="term_id" id="exam_term" class="form-select" required @disabled($coreLocked)>
                                <option value="">Select term</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}" data-year="{{ $term->academic_year_id }}"
                                            @selected(old('term_id', $exam->term_id ?? '') == $term->id)>
                                        {{ $term->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Window --}}
                <div class="form-section">
                    <div class="section-title">Marks entry window</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Marks open</label>
                            <input type="date" name="marks_open_date" class="form-control" @disabled($coreLocked)
                                   value="{{ old('marks_open_date', optional($exam?->marks_open_date)->toDateString()) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Marks close</label>
                            <input type="date" name="marks_close_date" class="form-control" @disabled($coreLocked)
                                   value="{{ old('marks_close_date', optional($exam?->marks_close_date)->toDateString()) }}">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-hint mb-2">
                                Teachers cannot enter or change marks outside these dates (both inclusive).
                                Both are required before the exam can be opened.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Weighting --}}
                <div class="form-section">
                    <div class="section-title">Weighting (optional)</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Weight (%)</label>
                            @php
                                $weightValue = old('weight', $exam?->weight);
                                $weightValue = ($weightValue === null || $weightValue === '') ? '' : (int) round((float) $weightValue);
                            @endphp
                            <input type="number" step="1" min="0" max="100" inputmode="numeric" name="weight"
                                   class="form-control no-wheel"
                                   value="{{ $weightValue }}" placeholder="Leave blank for none">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Grading scheme</label>
                            <select name="grading_scheme_id" class="form-select">
                                <option value="">School default</option>
                                @foreach($schemes as $scheme)
                                    <option value="{{ $scheme->id }}" @selected((string) old('grading_scheme_id', $exam?->grading_scheme_id ?? '') === (string) $scheme->id)>
                                        {{ $scheme->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-hint mb-2">
                                Only set a weight if your school combines assessments into one term result.
                                Leave it blank to report this assessment on its own. Weights do not have to add up to 100%.
                                Leave the scheme blank to use the school default for this kind of assessment.
                            </div>
                        </div>
                    </div>
                </div>

                @if($editing)
                    {{-- Description --}}
                    <div class="form-section">
                        <div class="section-title">Description</div>
                        <textarea name="description" rows="3" class="form-control"
                                  placeholder="Optional notes for staff">{{ old('description', $exam->description ?? '') }}</textarea>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>{{ $editing ? 'Update Exam' : 'Create Exam' }}
                    </button>
                    <a href="{{ $backUrl }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const year = document.getElementById('exam_year');
    const term = document.getElementById('exam_term');
    if (!year || !term) return;

    function filterTerms() {
        term.querySelectorAll('option[data-year]').forEach(opt => {
            opt.hidden = opt.dataset.year !== year.value;
        });
        const selected = term.options[term.selectedIndex];
        if (selected && selected.dataset.year && selected.dataset.year !== year.value) {
            term.value = '';
        }
    }
    year.addEventListener('change', filterTerms);
    filterTerms();
})();

document.querySelectorAll('input.no-wheel').forEach(function (input) {
    input.addEventListener('wheel', function (event) {
        event.preventDefault();
    }, { passive: false });
});
</script>

@include('academic.exams._styles')

@endsection
