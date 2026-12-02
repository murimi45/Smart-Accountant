@extends($layout)
@section('main')

@php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
    $showPosition = collect($rows)->contains(fn ($row) => collect($row['learners'])->contains(fn ($learner) => $learner['position']));
@endphp

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">{{ $subject->name }}</h4>
                <p class="text-muted mb-0">Means by class for the selected term</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId]) }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>All classes
                </a>
            </div>
        </div>
    </div>

    @include('academic.results._nav')
    @include('academic.exams._alerts')

    @forelse($rows as $row)
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">
                        <a href="{{ route($routes['class'], ['class' => $row['class'], 'academic_year_id' => $yearId, 'term_id' => $termId]) }}">{{ $row['class']->name }}</a>
                    </h5>
                    <span class="amount-text">Mean {{ $fmt($row['mean']) }} · {{ $row['graded'] }} graded · {{ $row['missing'] }} missing</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Result</th>
                            @if($showPosition)
                                <th>Position</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($row['learners'] as $learner)
                            <tr>
                                <td>
                                    <a class="grade-name" href="{{ route($routes['learner'], $learner['student_id']) }}">{{ $learner['name'] }}</a>
                                    <div class="description-text">{{ $learner['admission'] }}</div>
                                </td>
                                <td>
                                    <div class="grade-name">{{ $learner['primary'] }}</div>
                                    <div class="description-text">{{ $learner['secondary'] }}</div>
                                </td>
                                @if($showPosition)
                                    <td>{{ $learner['position'] ?? '—' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $showPosition ? 3 : 2 }}" class="text-center py-4 empty-state">No approved marks in this class yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card table-card">
            <div class="card-body text-center py-4 empty-state">This learning area is not on an exam for your classes this term.</div>
        </div>
    @endforelse
</div>

@include('academic.exams._styles')
@endsection
