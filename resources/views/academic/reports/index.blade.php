@extends($layout)
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Report cards</h4>
                <p class="text-muted mb-0">Comments, preview and publishing for the selected term</p>
            </div>
            @if($routes['settings'])
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route($routes['settings']) }}" class="btn btn-light">Settings</a>
                </div>
            @endif
        </div>
    </div>

    @include('academic.exams._alerts')

    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" @selected((int) $yearId === (int) $year->id)>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        @foreach($terms as $termOption)
                            <option value="{{ $termOption->id }}" @selected($term && (int) $term->id === (int) $termOption->id)>{{ $termOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All classes</option>
                        @foreach($classes as $classOption)
                            <option value="{{ $classOption->id }}" @selected((int) $classId === (int) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($term && $classId && $canPublish)
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-light" href="{{ route($routes['classPdf'], ['class' => $classId, 'term_id' => $term->id]) }}">Download class PDF</a>
            <form method="POST" action="{{ route($routes['classPublish'], ['class' => $classId, 'term_id' => $term->id]) }}">
                @csrf
                <input type="hidden" name="term_id" value="{{ $term->id }}">
                <button class="btn btn-success">Publish class</button>
            </form>
        </div>
    @elseif($term && $classId)
        <div class="mb-3">
            <a class="btn btn-light" href="{{ route($routes['classPdf'], ['class' => $classId, 'term_id' => $term->id]) }}">Download class PDF</a>
        </div>
    @endif

    <div class="card table-card">
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learner</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Fee balance</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>
                                <div class="grade-name">{{ $row['enrollment']->student?->full_name }}</div>
                                <div class="description-text">{{ $row['enrollment']->student?->admission }}</div>
                            </td>
                            <td>{{ $row['enrollment']->schoolClass?->name }}</td>
                            <td>{{ $row['card']?->isPublished() ? 'Published' : 'Draft' }}</td>
                            <td>KSh {{ number_format($row['balance'], 2) }}</td>
                            <td class="text-end">
                                @if($term)
                                    <a class="btn btn-sm btn-light" href="{{ route($routes['show'], ['student' => $row['enrollment']->student_id, 'term_id' => $term->id]) }}">Open</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">No learners are enrolled for this term.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('academic.exams._styles')
<style>
    .report-school { font-size: 20px; font-weight: 700; text-align: center; }
    .report-motto, .report-contact, .report-title, .report-meta { text-align: center; }
    .report-title { margin-top: 8px; font-weight: 700; text-transform: uppercase; }
    .report-identity, .report-results, .report-sign { width: 100%; border-collapse: collapse; margin: 12px 0; }
    .report-identity td, .report-results th, .report-results td, .report-sign td { border: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
    .report-results th { background: #f9fafb; }
    .report-detail { color: #6b7280; font-size: 12px; }
    .report-warning { color: #92400e; }
    .report-line { display: inline-block; width: 180px; border-bottom: 1px solid #111827; height: 28px; }
</style>
@endsection
