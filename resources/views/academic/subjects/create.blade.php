@extends('layouts.app')
@section('main')

@php $editing = isset($subject); @endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">{{ $editing ? 'Edit Learning Area' : 'Add Learning Area' }}</h4>
                <p class="text-muted mb-0">CBC subject / learning area configuration</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('subjects.index') }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    @include('academic.subjects._nav')

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <div class="d-flex">
                <i class="fa fa-exclamation-circle me-2 mt-1"></i>
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    {{-- Form --}}
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-book me-2"></i>{{ $editing ? 'Learning Area Details' : 'New Learning Area' }}
            </h5>
        </div>

        <div class="card-body form-body">
            <form method="POST" action="{{ $editing ? route('subjects.update', $subject) : route('subjects.store') }}">
                @csrf
                @if($editing) @method('PUT') @endif

                {{-- Basic Details --}}
                <div class="form-section">
                    <div class="section-title">Basic details</div>
                    <div class="row g-3">
                        <div class="col-md-{{ $editing ? '6' : '8' }}">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                   value="{{ old('name', $subject->name ?? '') }}"
                                   placeholder="e.g. Mathematics, Kiswahili, Creative Arts">
                        </div>
                        @if($editing)
                            <div class="col-md-3">
                                <label class="form-label">Code</label>
                                <input type="text" name="code" class="form-control"
                                       value="{{ old('code', $subject->code ?? '') }}" placeholder="e.g. MATH">
                            </div>
                        @endif
                        <div class="col-md-{{ $editing ? '3' : '4' }}">
                            <label class="form-label">Max marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" name="max_marks" class="form-control" required
                                   value="{{ old('max_marks', $subject->max_marks ?? 100) }}">
                        </div>
                    </div>
                </div>

                {{-- Settings --}}
                <div class="form-section">
                    <div class="section-title">Settings</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" @selected(old('status', $subject->status ?? 'active')==='active')>Active</option>
                                <option value="inactive" @selected(old('status', $subject->status ?? '')==='inactive')>Inactive</option>
                            </select>
                        </div>
                        @if($editing)
                            <div class="col-md-4">
                                <label class="form-label">Sort order</label>
                                <input type="number" name="sort_order" class="form-control" min="0"
                                       value="{{ old('sort_order', $subject->sort_order ?? 0) }}">
                            </div>
                        @endif
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_compulsory" value="1" id="is_compulsory"
                                       @checked(old('is_compulsory', $subject->is_compulsory ?? true))>
                                <label class="form-check-label" for="is_compulsory">Compulsory learning area</label>
                            </div>
                        </div>
                    </div>
                </div>

                @if($editing)
                    {{-- Description --}}
                    <div class="form-section">
                        <div class="section-title">Description</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="3" class="form-control">{{ old('description', $subject->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>{{ $editing ? 'Update' : 'Create' }} Learning Area
                    </button>
                    <a href="{{ route('subjects.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Base Variables */
:root {
    --primary-color: #79c347;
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

.form-body {
    padding: 24px 20px;
}

/* Form Sections */
.form-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--gray-100);
}

.section-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 12px;
}

/* Form Controls */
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
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.15);
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-check-input:checked {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.form-check-input:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.2);
}

.form-check-label {
    font-size: 14px;
    color: var(--gray-700);
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #5fa732;
    border-color: #5fa732;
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

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-body {
        padding: 16px;
    }

    .form-actions .btn {
        flex: 1;
    }
}
</style>

@endsection