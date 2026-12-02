@extends('layouts.teacher')
@section('main')

@php
    $statusBadge = fn ($s) => match ($s) {
        'submitted', 'approved', 'published' => 'badge-success',
        'under_review', 'locked' => 'badge-warning',
        'returned' => 'badge-info',
        default => 'badge-muted',
    };
@endphp

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Marks</h4>
                <p class="text-muted mb-0">Enter marks for the classes and learning areas you teach</p>
            </div>
        </div>
    </div>

    @include('academic.exams._alerts')

    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>My registers</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $exam = $row['exam'];
                                $assignment = $row['assignment'];
                                $sheet = $row['sheet'];
                            @endphp
                            <tr>
                                <td>
                                    <div class="grade-name">{{ $exam->name }}</div>
                                    <div class="description-text">{{ $exam->effectiveState() }}</div>
                                </td>
                                <td>{{ $assignment->classStreamLabel() }}</td>
                                <td>{{ $assignment->subject?->name }}</td>
                                <td>
                                    <span class="badge {{ $sheet ? $statusBadge($sheet->status) : 'badge-muted' }}">
                                        {{ $sheet ? $sheet->statusLabel() : 'Not started' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-success" href="{{ route('teacher.marks.show', ['exam' => $exam, 'class' => $assignment->class_id, 'subject' => $assignment->subject_id, 'stream' => $assignment->stream_id]) }}">
                                        {{ $sheet && ! $sheet->isEditable() ? 'View' : 'Enter marks' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 empty-state">
                                    <p class="mb-0">No exams are ready for your classes yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($review->isNotEmpty())
        <div class="card table-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-search me-2"></i>Waiting for your review</h5>
            </div>
            <div class="card-body p-0">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($review as $sheet)
                            <tr>
                                <td>{{ $sheet->exam?->name }}</td>
                                <td>{{ $sheet->classStreamLabel() }}</td>
                                <td>{{ $sheet->subject?->name }}</td>
                                <td><span class="badge {{ $statusBadge($sheet->status) }}">{{ $sheet->statusLabel() }}</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="{{ route('teacher.marks.show', ['exam' => $sheet->exam_id, 'class' => $sheet->class_id, 'subject' => $sheet->subject_id, 'stream' => $sheet->stream_id]) }}">Open</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@include('academic.exams._styles')

@endsection
