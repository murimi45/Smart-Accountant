@extends($layout)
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
                <h4 class="mb-1">{{ $subject->name }}</h4>
                <p class="text-muted mb-0">
                    {{ $exam->name }} · {{ $class->name }}{{ $sheet?->stream ? ' '.$sheet->stream->name : '' }}
                    · out of {{ rtrim(rtrim(number_format((float) $maxMarks, 2, '.', ''), '0'), '.') }}
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                @if($layout === 'layouts.teacher')
                    <a href="{{ route('teacher.marks.index') }}" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
                @else
                    <a href="{{ route('exams.marks.index', $exam) }}" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
                @endif
            </div>
        </div>
    </div>

    @if($layout === 'layouts.app')
        @include('academic.exams._nav')
    @endif
    @include('academic.exams._alerts')

    <div class="card table-card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>Mark register</h5>
                <span class="badge {{ $sheet ? $statusBadge($sheet->status) : 'badge-muted' }}">
                    {{ $sheet ? $sheet->statusLabel() : 'Not started' }}
                </span>
            </div>
        </div>
        <div class="card-body form-body">
            <div class="d-flex flex-wrap gap-4 mb-3">
                <div>
                    <div class="summary-label">Entered</div>
                    <div class="summary-value">{{ $entered }} of {{ $total }}</div>
                </div>
                <div>
                    <div class="summary-label">Still missing</div>
                    <div class="summary-value">{{ $missing->count() }}</div>
                </div>
                @if($showGrades && $subjectMean !== null)
                    <div>
                        <div class="summary-label">Subject mean</div>
                        <div class="summary-value">{{ \App\Models\ExamResult::formatNumber($subjectMean) }}%</div>
                    </div>
                @endif
            </div>

            @if($sheet?->status === 'returned' && $sheet->return_reason)
                <div class="notice notice-warning mb-3">
                    <i class="fa fa-undo me-2"></i>Returned for correction: {{ $sheet->return_reason }}
                </div>
            @endif

            @if($missing->isNotEmpty())
                <div class="notice notice-info mb-3">
                    <i class="fa fa-user-o me-2"></i>
                    Still missing:
                    {{ $missing->map(fn ($row) => $row->student?->full_name)->filter()->take(12)->implode(', ') }}@if($missing->count() > 12)…@endif
                </div>
            @endif

            @if(! $editable && (! $sheet || $sheet->isEditable()))
                <div class="notice notice-info mb-3">
                    <i class="fa fa-info-circle me-2"></i>
                    Marks can be entered only while this exam is open and today is inside the marks window.
                </div>
            @endif

            <form method="POST" action="{{ $editable ? $routes['save'] : '#' }}">
                @csrf
                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th style="width: 160px;">Entry</th>
                                <th style="width: 140px;">Score</th>
                                @if($showGrades)
                                    <th style="width: 140px;">Grade</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($learners as $learner)
                                @php
                                    $saved = $marks->get($learner->id);
                                    $entry = old('entries.'.$learner->id.'.entry', $saved->entry ?? 'missing');
                                    $score = old('entries.'.$learner->id.'.score', $saved && $saved->score !== null ? rtrim(rtrim(number_format((float) $saved->score, 2, '.', ''), '0'), '.') : '');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="grade-name">{{ $learner->student?->full_name }}</div>
                                        <div class="description-text">{{ $learner->student?->admission }}</div>
                                    </td>
                                    <td>
                                        <select name="entries[{{ $learner->id }}][entry]" class="form-select entry-select" @disabled(! $editable)>
                                            @foreach(\App\Models\ExamMark::ENTRIES as $value => $label)
                                                <option value="{{ $value }}" @selected($entry === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="1" min="0" max="{{ $maxMarks }}"
                                               name="entries[{{ $learner->id }}][score]"
                                               class="form-control no-wheel score-input"
                                               value="{{ $score }}"
                                               @disabled(! $editable || $entry !== 'mark')>
                                    </td>
                                    @if($showGrades)
                                        @php $result = $resultsByStudent->get($learner->student_id); @endphp
                                        <td>
                                            @if($result && $result->entry === 'mark')
                                                <div class="grade-name">{{ $result->grade_label ?? '—' }}</div>
                                                <div class="description-text">
                                                    {{ \App\Models\ExamResult::formatNumber($result->percentage) }}%
                                                    @if($result->position) · pos {{ $result->position }} @endif
                                                </div>
                                            @elseif($result)
                                                <span class="description-text">{{ \App\Models\ExamMark::ENTRIES[$result->entry] ?? $result->entry }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $showGrades ? 4 : 3 }}" class="text-center py-4 empty-state">
                                        No active learners are enrolled in this class for {{ $exam->term?->name }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($editable)
                    <div class="form-actions mt-3">
                        <button class="btn btn-light" formaction="{{ $routes['save'] }}"><i class="fa fa-save me-2"></i>Save draft</button>
                        <button class="btn btn-success" formaction="{{ $routes['submit'] }}"><i class="fa fa-paper-plane me-2"></i>Submit</button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if($sheet && $canModerate && $sheet->status === 'submitted')
        <form method="POST" action="{{ $routes['review'] }}" class="mb-3">
            @csrf
            <button class="btn btn-primary"><i class="fa fa-search me-2"></i>Take for review</button>
        </form>
    @endif

    @if($sheet && $canModerate && $sheet->status === 'under_review')
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0">Return for correction</h5></div>
            <div class="card-body form-body">
                <form method="POST" action="{{ $routes['return'] }}">
                    @csrf
                    <label class="form-label">Reason</label>
                    <input type="text" name="reason" class="form-control" required maxlength="1000" placeholder="What must the teacher correct?">
                    <button class="btn btn-warning mt-3"><i class="fa fa-undo me-2"></i>Return marks</button>
                </form>
            </div>
        </div>
    @endif

    @if($sheet && $hasAuthority)
        <div class="d-flex flex-wrap gap-2">
            @if($sheet->status === 'under_review')
                <form method="POST" action="{{ $routes['approve'] }}">@csrf
                    <button class="btn btn-success"><i class="fa fa-check me-2"></i>Approve</button>
                </form>
            @endif
            @if($sheet->status === 'approved')
                <form method="POST" action="{{ $routes['lock'] }}">@csrf
                    <button class="btn btn-warning"><i class="fa fa-lock me-2"></i>Lock</button>
                </form>
            @endif
            @if($sheet->status === 'locked')
                <form method="POST" action="{{ $routes['publish'] }}">@csrf
                    <button class="btn btn-success"><i class="fa fa-bullhorn me-2"></i>Publish marks</button>
                </form>
            @endif
            @if(in_array($sheet->status, ['approved', 'locked', 'published'], true))
                <form method="POST" action="{{ $routes['reopen'] }}" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    <input type="text" name="reason" class="form-control" required maxlength="1000" placeholder="Reason for reopening" style="max-width: 320px;">
                    <button class="btn btn-light"><i class="fa fa-unlock me-2"></i>Reopen</button>
                </form>
            @endif
        </div>
    @endif
</div>

@include('academic.exams._styles')

<script>
document.querySelectorAll('select.entry-select').forEach(function (select) {
    select.addEventListener('change', function () {
        const score = select.closest('tr').querySelector('.score-input');
        const isMark = select.value === 'mark';
        score.disabled = !isMark;
        if (!isMark) score.value = '';
    });
});
document.querySelectorAll('input.no-wheel').forEach(function (input) {
    input.addEventListener('wheel', function (event) {
        event.preventDefault();
    }, { passive: false });
});
</script>

@endsection
