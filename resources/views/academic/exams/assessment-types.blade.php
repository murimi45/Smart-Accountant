@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Assessment Types</h4>
                <p class="text-muted mb-0">Kinds of assessment your school runs, such as Opener, End Term or CBC Assessment</p>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    {{-- Add Form --}}
    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-plus-circle me-2"></i>Add Assessment Type
            </h5>
        </div>
        <div class="card-body form-body">
            <form method="POST" action="{{ route('assessment-types.store') }}" class="row g-3 align-items-end">
                @csrf
                <input type="hidden" name="status" value="active">
                <div class="col-md-5">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                           placeholder="e.g. End Term">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        @foreach(\App\Models\AssessmentType::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', 'exam') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100">
                        <i class="fa fa-plus me-2"></i>Add
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Types Table --}}
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-tags me-2"></i>Assessment Type List
                </h5>
                <span class="badge bg-light text-dark">{{ $types->count() }} Types</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Exams</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($types as $type)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon">{{ strtoupper(substr($type->name, 0, 1)) }}</div>
                                        <div class="ms-3">
                                            <div class="grade-name">{{ $type->name }}</div>
                                            @if($type->description)
                                                <div class="description-text">{{ \Illuminate\Support\Str::limit($type->description, 60) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="year-text">{{ $type->categoryLabel() }}</span></td>
                                <td><span class="amount-text">{{ $type->exams_count }}</span></td>
                                <td>
                                    @if($type->isActive())
                                        <span class="badge badge-success"><i class="fa fa-check-circle me-1"></i>Active</span>
                                    @else
                                        <span class="badge-method">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('assessment-types.edit', $type) }}"
                                           class="btn btn-sm btn-light" title="Edit Assessment Type">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('assessment-types.destroy', $type) }}"
                                              onsubmit="return confirm('Delete this assessment type?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Delete Assessment Type">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No assessment types yet</p>
                                        <small class="d-block mb-3">
                                            Add your own above, or start with common ones (Opener, Midterm, End Term, CAT, Project, Practical, CBC Assessment). You can rename or remove them later.
                                        </small>
                                        <form method="POST" action="{{ route('assessment-types.defaults') }}">
                                            @csrf
                                            <button class="btn btn-success">
                                                <i class="fa fa-magic me-2"></i>Add suggested types
                                            </button>
                                        </form>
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
