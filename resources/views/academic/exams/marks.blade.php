@extends('layouts.app')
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
                <h4 class="mb-1">{{ $exam->name }}</h4>
                <p class="text-muted mb-0">Mark sheets submitted by teachers</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('exams.show', $exam) }}" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back to exam</a>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-list me-2"></i>Registers</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Entered</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php $sheet = $row['sheet']; @endphp
                            <tr>
                                <td>{{ $sheet->classStreamLabel() }}</td>
                                <td>{{ $sheet->subject?->name }}</td>
                                <td>{{ $row['entered'] }} of {{ $row['total'] }}</td>
                                <td><span class="badge {{ $statusBadge($sheet->status) }}">{{ $sheet->statusLabel() }}</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="{{ route('exams.marks.show', [$exam, $sheet]) }}">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 empty-state">
                                    <p class="mb-0">No teacher has started a mark register for this exam.</p>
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
