@extends($layout)
@section('main')

@php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
@endphp

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Grading &amp; performance</h4>
                <p class="text-muted mb-0">Approved marks, grades and means for the selected term</p>
            </div>
            @if($routes['recalculate'] && $yearId && $termId)
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <form method="POST" action="{{ route($routes['recalculate']) }}">
                        @csrf
                        <input type="hidden" name="academic_year_id" value="{{ $yearId }}">
                        <input type="hidden" name="term_id" value="{{ $termId }}">
                        <button class="btn btn-light"><i class="fa fa-refresh me-2"></i>Recalculate grades</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @include('academic.results._nav')
    @include('academic.exams._alerts')
    @include('academic.results._filters')

    @if(isset($hasSchemes) && ! $hasSchemes && $routes['recalculate'])
        <div class="notice notice-warning mb-4">
            <i class="fa fa-exclamation-triangle me-2"></i>
            Percentages can be calculated, but grades stay blank until you
            <a href="{{ route('grading-schemes.index') }}">add a grading scheme</a>.
        </div>
    @endif

    @if(($matches ?? collect())->isNotEmpty())
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0">Matching learners</h5></div>
            <div class="card-body">
                @foreach($matches as $student)
                    <a class="d-block mb-1" href="{{ route($routes['learner'], $student) }}">{{ $student->full_name }} <span class="text-muted">{{ $student->admission }}</span></a>
                @endforeach
            </div>
        </div>
    @elseif(($q ?? '') !== '')
        <div class="notice notice-info mb-4">No learner matched that search.</div>
    @endif

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-th-large me-2"></i>Classes</h5>
        </div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Learning areas</th>
                        <th>Learners with marks</th>
                        <th>Class mean</th>
                        <th>Missing</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>
                                <a class="grade-name" href="{{ route($routes['class'], ['class' => $row['class'], 'academic_year_id' => $yearId, 'term_id' => $termId]) }}">
                                    {{ $row['class']->name }}
                                </a>
                            </td>
                            <td>{{ $row['subjects'] }}</td>
                            <td>{{ $row['graded'] }}</td>
                            <td><span class="amount-text">{{ $fmt($row['mean']) }}</span></td>
                            <td>{{ $row['missing'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">
                                No classes have an exam in this term yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="form-hint mt-3 mb-0">Class mean is the average of each learner's subject percentages. Where an exam has a weight, those exams are combined first.</p>
</div>

@include('academic.exams._styles')
@endsection
