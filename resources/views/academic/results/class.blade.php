@extends($layout)
@section('main')

@php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
@endphp

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">{{ $class->name }}</h4>
                <p class="text-muted mb-0">
                    Class mean {{ $fmt($report['class_mean']) }}
                    @if($report['rankings'])
                        · positions are on because the grading scheme allows them
                    @endif
                </p>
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

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Subject means</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learning area</th>
                        <th>Mean</th>
                        <th>Graded</th>
                        <th>Missing</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['subjects'] as $subject)
                        <tr>
                            <td>
                                <a class="grade-name" href="{{ route($routes['subject'], ['subject' => $subject['id'], 'academic_year_id' => $yearId, 'term_id' => $termId]) }}">
                                    {{ $subject['name'] }}
                                </a>
                            </td>
                            <td><span class="amount-text">{{ $fmt($subject['mean']) }}</span></td>
                            <td>{{ $subject['graded'] }}</td>
                            <td>{{ $subject['missing'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 empty-state">No learning areas in this class for the term.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">Learners</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learner</th>
                        @foreach($report['subjects'] as $subject)
                            <th>{{ $subject['name'] }}</th>
                        @endforeach
                        <th>Mean</th>
                        @if($report['rankings'])
                            <th>Position</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['learners'] as $learner)
                        <tr>
                            <td>
                                <a class="grade-name" href="{{ route($routes['learner'], $learner['student_id']) }}">{{ $learner['name'] }}</a>
                                <div class="description-text">{{ $learner['admission'] }}</div>
                            </td>
                            @foreach($learner['cells'] as $cell)
                                <td>
                                    <div class="grade-name">{{ $cell['primary'] }}</div>
                                    @if($cell['secondary'] !== '')
                                        <div class="description-text">
                                            {{ $cell['secondary'] }}
                                            @if($cell['position']) · pos {{ $cell['position'] }} @endif
                                        </div>
                                    @endif
                                    @if($cell['detail'] !== '')
                                        <div class="description-text">{{ $cell['detail'] }}</div>
                                    @endif
                                </td>
                            @endforeach
                            <td><span class="amount-text">{{ $fmt($learner['mean']) }}</span></td>
                            @if($report['rankings'])
                                <td>{{ $learner['position'] ?? '—' }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 2 + count($report['subjects']) }}" class="text-center py-4 empty-state">No learners are enrolled for this term.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('academic.exams._styles')
@endsection
