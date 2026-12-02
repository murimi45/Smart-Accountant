@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Add New Student</h4>
                <p class="text-muted mb-0">Register a student and place them in a class for the current term</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ route('listStudents') }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex">
                <i class="fa fa-exclamation-circle me-2 mt-1"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('insertStudents') }}" method="POST">
        @csrf

        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fa fa-user me-2"></i>Personal information
                </h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" required
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter full name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="guardian_name" class="form-label">Guardian name</label>
                        <input type="text" id="guardian_name" name="guardian_name"
                               value="{{ old('guardian_name') }}"
                               class="form-control @error('guardian_name') is-invalid @enderror"
                               placeholder="Enter guardian name">
                        @error('guardian_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" id="phone" name="phone"
                               value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Enter phone number">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="admission" class="form-label">Admission number <span class="text-danger">*</span></label>
                        <input type="text" id="admission" name="admission" required
                               value="{{ old('admission') }}"
                               class="form-control @error('admission') is-invalid @enderror"
                               placeholder="Enter admission number">
                        @error('admission') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                        <select id="gender" name="gender" required
                                class="form-select @error('gender') is-invalid @enderror">
                            <option value="">Select gender</option>
                            <option value="male" @selected(old('gender') === 'male')>Male</option>
                            <option value="female" @selected(old('gender') === 'female')>Female</option>
                        </select>
                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fa fa-graduation-cap me-2"></i>Class and term
                </h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="class_id" class="form-label">Class <span class="text-danger">*</span></label>
                        <select id="class_id" name="class_id" required
                                class="form-select @error('class_id') is-invalid @enderror">
                            <option value="">Select class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
                        <select id="term_id" name="term_id" required
                                class="form-select @error('term_id') is-invalid @enderror">
                            <option value="">Select term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}" @selected(old('term_id', $activeTerm?->id) == $term->id)>
                                    {{ $term->name }}@if($term->year) — {{ $term->year }}@endif
                                </option>
                            @endforeach
                        </select>
                        @error('term_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            @if($activeTerm ?? null)
                                <div class="form-hint">Preselected to the school's current term, {{ $activeTerm->name }}@if($activeTerm->year) ({{ $activeTerm->year }})@endif.</div>
                            @endif
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer form-footer">
                <a href="{{ route('listStudents') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i>Register Student
                </button>
            </div>
        </div>
    </form>
</div>

<style>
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

.form-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 16px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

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

.form-control:focus,
.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-control.is-invalid,
.form-select.is-invalid {
    border-color: var(--danger-color);
}

.invalid-feedback {
    font-size: 12px;
}

.form-hint {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 4px;
}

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
    color: var(--gray-700);
}

.alert {
    border-radius: var(--border-radius);
    border: none;
    padding: 12px 16px;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

@media (max-width: 768px) {
    .form-footer {
        flex-direction: column-reverse;
        padding: 16px;
    }

    .form-footer .btn {
        width: 100%;
    }
}
</style>

@endsection
