@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Class Allocation</h4>
                <p class="text-muted mb-0">Assign CBC learning areas to classes and streams</p>
            </div>
        </div>
    </div>

    @include('academic.subjects._nav')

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

    {{-- Filter --}}
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" @selected((int)$selectedYearId === (int)$year->id)>
                                {{ $year->name }} @if($year->is_current)(Active)@endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected((string)$selectedClassId === (string)$class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- Allocate Form --}}
    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-plus-circle me-2"></i>Allocate Learning Area
            </h5>
        </div>
        <div class="card-body form-body">
            <form method="POST" action="{{ route('class-subjects.store') }}" class="row g-3 align-items-end">
                @csrf
                <input type="hidden" name="academic_year_id" value="{{ $selectedYearId }}">
                <div class="col-md-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" id="alloc_class_id" class="form-select" required>
                        <option value="">Select class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Stream</label>
                    <select name="stream_id" id="alloc_stream_id" class="form-select">
                        <option value="">All streams</option>
                        @foreach($streams as $stream)
                            <option value="{{ $stream->id }}" data-class="{{ $stream->class_id }}">
                                {{ $stream->class?->name }} {{ $stream->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Learning area</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Max marks override</label>
                    <input type="number" step="0.01" name="max_marks" class="form-control" placeholder="Optional">
                </div>
                <div class="col-md-2">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_compulsory" value="1" id="alloc_compulsory" checked>
                        <label class="form-check-label" for="alloc_compulsory">Compulsory</label>
                    </div>
                    <button class="btn btn-success w-100">
                        <i class="fa fa-plus me-2"></i>Allocate
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Current Allocations Table --}}
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-sitemap me-2"></i>Current Allocations
                </h5>
                <span class="badge bg-light text-dark">{{ count($allocations) }} Allocations</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Stream</th>
                            <th>Learning Area</th>
                            <th>Type</th>
                            <th>Max Marks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allocations as $row)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon">
                                            {{ strtoupper(substr($row->schoolClass?->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div class="ms-3">
                                            <div class="grade-name">{{ $row->schoolClass?->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="term-badge">{{ $row->streamLabel() }}</span>
                                </td>
                                <td>
                                    <span class="subject-text">{{ $row->subject?->name }}</span>
                                </td>
                                <td>
                                    @if($row->is_compulsory)
                                        <span class="badge badge-success">
                                            <i class="fa fa-check-circle me-1"></i>Compulsory
                                        </span>
                                    @else
                                        <span class="badge-method">Optional</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="marks-text">{{ number_format($row->effectiveMaxMarks(), 0) }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('class-subjects.edit', $row) }}"
                                           class="btn btn-sm btn-light" title="Edit Allocation">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('class-subjects.destroy', $row) }}"
                                              onsubmit="return confirm('Remove this allocation?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Remove Allocation">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No allocations found</p>
                                        <small class="d-block">No allocations for this filter. Use the form above to add one</small>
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

<script>
document.getElementById('alloc_class_id')?.addEventListener('change', function () {
    const classId = this.value;
    document.querySelectorAll('#alloc_stream_id option[data-class]').forEach(opt => {
        opt.hidden = classId && opt.dataset.class !== classId;
    });
    document.getElementById('alloc_stream_id').value = '';
});
</script>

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

/* Cards */
.table-card,
.filter-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.filter-card .card-body,
.form-body {
    padding: 16px 20px;
}

/* Form Controls */
.filter-card .form-label,
.form-body .form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.filter-card .form-select,
.form-body .form-select,
.form-body .form-control {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.filter-card .form-select:focus,
.form-body .form-select:focus,
.form-body .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.15);
}

.form-body .form-control::placeholder {
    color: var(--gray-400);
}

.form-body .form-check-input:checked {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.form-body .form-check-input:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.2);
}

.form-body .form-check-label {
    font-size: 14px;
    color: var(--gray-700);
}

/* Table */
.fee-table {
    font-size: 14px;
}

.fee-table thead {
    background-color: var(--gray-50);
    border-bottom: 2px solid var(--gray-200);
}

.fee-table thead th {
    font-weight: 600;
    color: var(--gray-700);
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.fee-table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid var(--gray-100);
}

.fee-table tbody tr:hover {
    background-color: var(--gray-50);
}

/* Class Icon */
.grade-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background-color: var(--gray-100);
    color: var(--gray-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    flex-shrink: 0;
}

.grade-name {
    font-weight: 500;
    color: var(--gray-900);
}

/* Text */
.subject-text {
    color: var(--gray-900);
    font-weight: 500;
}

.marks-text {
    color: var(--gray-700);
    font-weight: 600;
    font-size: 14px;
}

/* Stream Pill */
.term-badge {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

/* Badges */
.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
}

.badge-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.badge-method {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-buttons .btn-sm {
    padding: 6px 12px;
    font-size: 13px;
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

.btn-danger {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}

.btn-danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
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

/* Empty State */
.empty-state {
    color: var(--gray-400);
}

.empty-state i {
    opacity: 0.3;
}

.empty-state p {
    font-size: 16px;
    font-weight: 500;
    color: var(--gray-600);
}

.empty-state small {
    color: var(--gray-500);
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
    .grade-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .action-buttons .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }

    .fee-table {
        font-size: 13px;
    }

    .fee-table thead th,
    .fee-table tbody td {
        padding: 10px;
    }
}
</style>

@endsection