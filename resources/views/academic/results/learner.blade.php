@extends($layout)
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">{{ $student->full_name }}</h4>
                <p class="text-muted mb-0">{{ $student->admission }} · stored results, kept when the learner changes class</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId]) }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Analysis
                </a>
            </div>
        </div>
    </div>

    @include('academic.results._nav')
    @include('academic.exams._alerts')

    @forelse($groups as $group)
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0">{{ $group['heading'] }}</h5></div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Exam</th>
                            <th>Score</th>
                            <th>%</th>
                            <th>Grade</th>
                            <th>Weight</th>
                            <th>Position</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($group['rows'] as $row)
                            <tr>
                                <td>{{ $row['class'] }}</td>
                                <td>{{ $row['subject'] }}</td>
                                <td>{{ $row['exam'] }}</td>
                                <td>{{ $row['entry'] }}</td>
                                <td>{{ $row['percentage'] }}</td>
                                <td><span class="grade-name">{{ $row['grade'] }}</span></td>
                                <td>{{ $row['weight'] }}</td>
                                <td>{{ $row['position'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($group['totals'] !== [])
                <div class="card-body form-body">
                    <div class="summary-label mb-2">Weighted term total</div>
                    @foreach($group['totals'] as $total)
                        <div class="mb-1">
                            <span class="grade-name">{{ $total['subject'] }}</span>
                            {{ $total['percentage'] }}%
                            @if($total['grade']) {{ $total['grade'] }} @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <div class="card table-card">
            <div class="card-body text-center py-4 empty-state">No approved results are stored for this learner yet.</div>
        </div>
    @endforelse
</div>

@include('academic.exams._styles')
@endsection
