@extends($layout)
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Attendance</h4>
                <p class="text-muted mb-0">{{ $settings->late_counts_as === 'absent' ? 'Late counts as absent.' : 'Late counts as attended.' }} Excused counts as attended.</p>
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
                <div class="col-md-3">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" @selected((int) $yearId === (int) $year->id)>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        @foreach($terms as $termOption)
                            <option value="{{ $termOption->id }}" @selected($term && (int) $term->id === (int) $termOption->id)>{{ $termOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Choose a class</option>
                        @foreach($classes as $classOption)
                            <option value="{{ $classOption->id }}" @selected($class && (int) $class->id === (int) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if($streams->isNotEmpty())
                    <div class="col-md-3">
                        <label class="form-label">Stream</label>
                        <select name="stream_id" class="form-select" onchange="this.form.submit()">
                            @foreach($streams as $streamOption)
                                <option value="{{ $streamOption->id }}" @selected((int) $streamId === (int) $streamOption->id)>{{ $streamOption->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Session</label>
                    <select name="session" class="form-select" onchange="this.form.submit()">
                        @foreach($settings->sessions ?: [] as $sessionOption)
                            <option value="{{ $sessionOption }}" @selected($session === $sessionOption)>{{ $sessionOption }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($class && $term)
        <form method="POST" action="{{ route($routes['store']) }}">
            @csrf
            <input type="hidden" name="term_id" value="{{ $term->id }}">
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="stream_id" value="{{ $streamId }}">
            <input type="hidden" name="register_date" value="{{ $date }}">
            <input type="hidden" name="session" value="{{ $session }}">

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th style="width: 220px;">Mark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($learners as $enrollment)
                                @php($current = old('marks.'.$enrollment->student_id, $existing->get($enrollment->student_id)?->status ?? 'present'))
                                <tr>
                                    <td>
                                        <div class="grade-name">{{ $enrollment->student?->full_name }}</div>
                                        <div class="description-text">{{ $enrollment->student?->admission }}</div>
                                    </td>
                                    <td>
                                        <select name="marks[{{ $enrollment->student_id }}]" class="form-select">
                                            @foreach($statuses as $value => $label)
                                                <option value="{{ $value }}" @selected($current === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 empty-state">No learners are enrolled in this class for the term.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($learners->isNotEmpty())
                    <div class="card-body">
                        <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save register</button>
                    </div>
                @endif
            </div>
        </form>
    @endif
</div>

@include('academic.exams._styles')
@endsection
