@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Edit Assessment Type</h4>
                <p class="text-muted mb-0">Update how this kind of assessment is named and grouped</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('assessment-types.index') }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-tags me-2"></i>Assessment Type Details</h5>
        </div>

        <div class="card-body form-body roomy">
            <form method="POST" action="{{ route('assessment-types.update', $assessmentType) }}">
                @csrf
                @method('PUT')

                <div class="form-section">
                    <div class="section-title">Basic details</div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                   value="{{ old('name', $assessmentType->name) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                @foreach(\App\Models\AssessmentType::CATEGORIES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('category', $assessmentType->category) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-title">Settings</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" @selected(old('status', $assessmentType->status) === 'active')>Active</option>
                                <option value="inactive" @selected(old('status', $assessmentType->status) === 'inactive')>Inactive</option>
                            </select>
                            <div class="form-hint">Inactive types cannot be picked for new exams.</div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Update Assessment Type
                    </button>
                    <a href="{{ route('assessment-types.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@include('academic.exams._styles')

@endsection
