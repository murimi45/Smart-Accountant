@extends('layouts.app')
@section('main')

@php
    $statusBadge = fn ($s) => match ($s) {
        'open' => 'badge-success',
        'closed' => 'badge-warning',
        'published' => 'badge-info',
        default => 'badge-muted',
    };
@endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Examination Configuration</h4>
                <p class="text-muted mb-0">Set up assessments, who sits them and when marks can be entered</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('exams.create') }}" class="btn btn-success">
                    <i class="fa fa-plus me-2"></i>Create Exam
                </a>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    {{-- Filters --}}
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" @selected((int)$selectedYearId === (int)$year->id)>
                                {{ $year->name }} @if($year->is_current)(Active)@endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All terms</option>
                        @foreach($terms as $term)
                            <option value="{{ $term->id }}" @selected((string)request('term_id') === (string)$term->id)>{{ $term->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="assessment_type_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All types</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" @selected((string)request('assessment_type_id') === (string)$type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All statuses</option>
                        @foreach(\App\Models\Exam::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- Exams Table --}}
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-file-text-o me-2"></i>Exam List
                </h5>
                <span class="badge bg-light text-dark">{{ $exams->count() }} Exams</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Term</th>
                            <th>Marks Window</th>
                            <th>Weight</th>
                            <th>Setup</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon">{{ strtoupper(substr($exam->name, 0, 1)) }}</div>
                                        <div class="ms-3">
                                            <a href="{{ route('exams.show', $exam) }}" class="grade-name text-decoration-none">{{ $exam->name }}</a>
                                            <div class="description-text">{{ $exam->assessmentType?->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="term-badge">{{ $exam->term?->name }}</span></td>
                                <td>
                                    @if($exam->marks_open_date && $exam->marks_close_date)
                                        <span class="year-text">
                                            {{ $exam->marks_open_date->format('d M') }} – {{ $exam->marks_close_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted description-empty"><i class="fa fa-minus me-1"></i>Not set</span>
                                    @endif
                                </td>
                                <td>
                                    @if($exam->weight !== null)
                                        <span class="amount-text">{{ number_format((float) $exam->weight, 0) }}%</span>
                                    @else
                                        <span class="text-muted description-empty">Reported separately</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="year-text">{{ $exam->classes_count }} class rows · {{ $exam->subjects_count }} learning areas</span>
                                </td>
                                <td>
                                    <span class="badge {{ $statusBadge($exam->status) }}">{{ $exam->effectiveState() }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('exams.show', $exam) }}" class="btn btn-sm btn-light" title="Manage Exam">
                                            <i class="fa fa-cog"></i>
                                        </a>
                                        @if($exam->canEditDetails())
                                            <a href="{{ route('exams.edit', $exam) }}" class="btn btn-sm btn-light" title="Edit Exam">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        @endif
                                        @if($exam->canBeDeleted())
                                            <form method="POST" action="{{ route('exams.destroy', $exam) }}"
                                                  onsubmit="return confirm('Delete this draft exam?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger" title="Delete Draft Exam">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No exams found</p>
                                        <small class="d-block mb-3">
                                            Create an exam for this academic year. Make sure you have
                                            <a href="{{ route('assessment-types.index') }}">assessment types</a> first.
                                        </small>
                                        <a href="{{ route('exams.create') }}" class="btn btn-success">
                                            <i class="fa fa-plus me-2"></i>Create Exam
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('academic.exams._styles')

@endsection
