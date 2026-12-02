@extends('layouts.app')
@section('main')

@php
    $startDate = isset($term) && $term->start_date ? \Carbon\Carbon::parse($term->start_date)->format('Y-m-d') : '';
    $endDate   = isset($term) && $term->end_date ? \Carbon\Carbon::parse($term->end_date)->format('Y-m-d') : '';
@endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Add New Term</h4>
                <p class="text-muted mb-0">Create a new academic term in the system</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('termlist') }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('insertterm') }}" method="POST">
        @csrf

        {{-- Basic Information --}}
        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fa fa-info-circle me-2"></i>Basic Information
                </h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Term name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $term->name ?? '') }}"
                               placeholder="e.g., Term 1, First Semester"
                               required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="term_number" class="form-label">Term number <span class="text-danger">*</span></label>
                        <input type="number" id="term_number" name="term_number" min="1"
                               class="form-control @error('term_number') is-invalid @enderror"
                               value="{{ old('term_number', $term->term_number ?? '') }}"
                               placeholder="e.g., 1 for Term 1, 2 for Term 2"
                               required>
                        @error('term_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="academic_year_id" class="form-label">Academic year <span class="text-danger">*</span></label>
                        <select id="academic_year_id" name="academic_year_id"
                                class="form-select @error('academic_year_id') is-invalid @enderror"
                                required>
                            <option value="">Select academic year</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}"
                                    @selected(old('academic_year_id', $term->academic_year_id ?? '') == $year->id)>
                                    {{ $year->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Term Schedule --}}
        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fa fa-clock-o me-2"></i>Term Schedule
                </h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label">Start date <span class="text-danger">*</span></label>
                        <input type="date" id="start_date" name="start_date"
                               class="form-control @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date', $startDate) }}"
                               required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="end_date" class="form-label">End date</label>
                        <input type="date" id="end_date" name="end_date"
                               class="form-control @error('end_date') is-invalid @enderror"
                               value="{{ old('end_date', $endDate) }}">
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="form-hint">Optional. Must be on or after the start date.</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer form-footer">
                <a href="{{ route('termlist') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i>Create Term
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Base Variables */
:root {
    --primary-color: #36a9e2;
    --success-color: #79c347;
    --success-dark: #5fa732;
    --danger-color: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-900: #111827;
    --border-radius: 8px;
}

/* Page Header */
.page-header h4 {
    font-size: 24px;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0;
}

.page-header p {
    font-size: 14px;
    color: var(--gray-500);
}

/* Card */
.table-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.table-card .card-header h5 {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-900);
}

/* Form body / footer */
.form-body {
    padding: 20px;
}

.form-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 16px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

/* Form controls */
.form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.form-control,
.form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    padding: 9px 12px;
    font-size: 14px;
    color: var(--gray-900);
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
}

.form-control.is-invalid,
.form-select.is-invalid {
    border-color: var(--danger-color);
}

.form-control.is-invalid:focus,
.form-select.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

.invalid-feedback {
    font-size: 12px;
}

.form-hint {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 4px;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: 0.6;
}

input[type="date"]::-webkit-calendar-picker-indicator:hover {
    opacity: 1;
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-success {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.btn-success:hover {
    background-color: var(--success-dark);
    border-color: var(--success-dark);
}

.btn-light {
    background-color: var(--gray-100);
    border-color: var(--gray-200);
    color: var(--gray-700);
}

.btn-light:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
}

/* Alerts */
.alert {
    border-radius: var(--border-radius);
    border: none;
    padding: 12px 16px;
}

.alert-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-body,
    .form-footer {
        padding: 16px;
    }

    .form-footer {
        flex-direction: column-reverse;
    }

    .form-footer .btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const start = document.getElementById('start_date');
    const end = document.getElementById('end_date');
    if (!start || !end) return;

    function syncMin() {
        end.min = start.value || '';
    }

    start.addEventListener('change', syncMin);
    syncMin();
});
</script>

@endsection