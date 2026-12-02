@extends('layouts.app')
@section('main')

@php
    $backUrl = route('teacher-assignments.index', ['academic_year_id' => $teacherAssignment->academic_year_id]);
@endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Edit Teacher Assignment</h4>
                <p class="text-muted mb-0">Update the teacher, class, stream or learning area</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ $backUrl }}" class="btn btn-light">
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
                <i class="fa fa-chalkboard-teacher me-2"></i>Assignment Details
            </h5>
        </div>

        <div class="card-body form-body">
            <form method="POST" action="{{ route('teacher-assignments.update', $teacherAssignment) }}">
                @csrf
                @method('PUT')

                {{-- Teacher --}}
                <div class="form-section">
                    <div class="section-title">Teacher and period</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Teacher <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select" required>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" @selected(old('teacher_id', $teacherAssignment->teacher_id) == $teacher->id)>
                                        {{ $teacher->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                @foreach($years as $year)
                                    <option value="{{ $year->id }}" @selected(old('academic_year_id', $teacherAssignment->academic_year_id) == $year->id)>
                                        {{ $year->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Term (optional)</label>
                            <select name="term_id" class="form-select">
                                <option value="">Whole year</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}" @selected(old('term_id', $teacherAssignment->term_id) == $term->id)>
                                        {{ $term->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Class --}}
                <div class="form-section">
                    <div class="section-title">Class and learning area</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="edit_ta_class_id" class="form-select" required>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id', $teacherAssignment->class_id) == $class->id)>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stream</label>
                            <select name="stream_id" id="edit_ta_stream_id" class="form-select">
                                <option value="">All streams</option>
                                @foreach($streams as $stream)
                                    <option value="{{ $stream->id }}"
                                            data-class="{{ $stream->class_id }}"
                                            @selected(old('stream_id', $teacherAssignment->stream_id) == $stream->id)>
                                        {{ $stream->class?->name }} {{ $stream->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Learning area <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected(old('subject_id', $teacherAssignment->subject_id) == $subject->id)>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">The learning area must already be allocated to the class.</small>
                </div>

                {{-- Actions --}}
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Update Assignment
                    </button>
                    <a href="{{ $backUrl }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const classSelect = document.getElementById('edit_ta_class_id');
    const streamSelect = document.getElementById('edit_ta_stream_id');
    function filterStreams() {
        const classId = classSelect.value;
        streamSelect.querySelectorAll('option[data-class]').forEach(opt => {
            opt.hidden = classId && opt.dataset.class !== classId;
        });
    }
    classSelect?.addEventListener('change', () => { streamSelect.value = ''; filterStreams(); });
    filterStreams();
})();
</script>

@include('academic.subjects._edit-styles')

@endsection
