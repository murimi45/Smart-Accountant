@extends('layouts.teacher')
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
            <div class="col-md-8">
                <h4 class="mb-1">Exams</h4>
                <p class="text-muted mb-0">
                    Assessments that apply to your classes and learning areas
                    @if($currentYear) · {{ $currentYear->name }} @endif
                </p>
            </div>
        </div>
    </div>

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

    <div class="notice notice-info mb-4">
        <i class="fa fa-info-circle me-2"></i>
        You can enter or change marks while an exam is <strong>Open</strong> and today is inside its marks window.
        Open <a href="{{ route('teacher.marks.index') }}">Marks</a> to fill in a register.
    </div>

    @forelse($items as $item)
        @php $exam = $item['exam']; @endphp
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">
                        <i class="fa fa-file-text-o me-2"></i>{{ $exam->name }}
                    </h5>
                    <span class="badge {{ $statusBadge($exam->status) }}">{{ $exam->effectiveState() }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="p-3 d-flex flex-wrap gap-4 border-bottom" style="border-color: var(--gray-100) !important;">
                    <div>
                        <div class="summary-label">Type</div>
                        <div class="summary-value">{{ $exam->assessmentType?->name }}</div>
                    </div>
                    <div>
                        <div class="summary-label">Term</div>
                        <div class="summary-value">{{ $exam->term?->name }}</div>
                    </div>
                    <div>
                        <div class="summary-label">Marks window</div>
                        <div class="summary-value">
                            @if($exam->marks_open_date && $exam->marks_close_date)
                                {{ $exam->marks_open_date->format('d M') }} – {{ $exam->marks_close_date->format('d M Y') }}
                            @else
                                <span class="text-muted description-empty">Not set</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Class / Stream</th>
                                <th>Learning Area</th>
                                <th>Max Marks</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($item['rows'] as $row)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="grade-icon">{{ strtoupper(substr($row['class_stream'] ?: '?', 0, 1)) }}</div>
                                            <div class="ms-3"><div class="grade-name">{{ $row['class_stream'] }}</div></div>
                                        </div>
                                    </td>
                                    <td><span class="subject-text">{{ $row['subject'] }}</span></td>
                                    <td><span class="marks-text">{{ $row['max_marks'] !== null ? number_format($row['max_marks'], 0) : '—' }}</span></td>
                                    <td class="text-end">
                                        @if($exam->acceptsMarks() || ! empty($row['class_id']))
                                            <a class="btn btn-sm {{ $exam->acceptsMarks() ? 'btn-success' : 'btn-light' }}"
                                               href="{{ route('teacher.marks.show', ['exam' => $exam, 'class' => $row['class_id'], 'subject' => $row['subject_id'], 'stream' => $row['stream_id']]) }}">
                                                {{ $exam->acceptsMarks() ? 'Enter marks' : 'View' }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="card table-card">
            <div class="card-body">
                <div class="empty-state text-center py-5">
                    <i class="fa fa-inbox fa-3x mb-3"></i>
                    <p class="mb-2">No exams for your classes yet</p>
                    <small class="d-block">
                        Exams appear here once your administrator opens them for the classes and
                        learning areas you teach.
                    </small>
                </div>
            </div>
        </div>
    @endforelse
</div>

@include('academic.exams._styles')

<style>
.marks-text {
    color: var(--gray-700);
    font-weight: 600;
    font-size: 14px;
}
</style>

@endsection
