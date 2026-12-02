@extends($layout)
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Missing marks</h4>
                <p class="text-muted mb-0">{{ $report['total'] }} {{ \Illuminate\Support\Str::plural('gap', $report['total']) }} where a learner has no approved mark, absence or exemption</p>
            </div>
        </div>
    </div>

    @include('academic.results._nav')
    @include('academic.exams._alerts')
    @include('academic.results._filters')

    <div class="card table-card">
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learner</th>
                        <th>Class</th>
                        <th>Learning area</th>
                        <th>Exam</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['rows'] as $row)
                        <tr>
                            <td>
                                <div class="grade-name">{{ $row['learner'] }}</div>
                                <div class="description-text">{{ $row['admission'] }}</div>
                            </td>
                            <td>{{ $row['class'] }}</td>
                            <td>{{ $row['subject'] }}</td>
                            <td>{{ $row['exam'] }}</td>
                            <td>{{ $row['reason'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">Every learner on an open exam has an approved mark, absence or exemption.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($report['total'] > count($report['rows']))
        <p class="form-hint mt-3">Showing the first {{ count($report['rows']) }} of {{ $report['total'] }}.</p>
    @endif
</div>

@include('academic.exams._styles')
@endsection
