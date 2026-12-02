@extends('layouts.app')
@section('main')

@php
    $canEditStructure = $exam->canEditStructure();
    $locked = $exam->isLockedByYear();
    $flow = [
        'draft' => 'Draft',
        'open' => 'Open',
        'closed' => 'Closed',
        'published' => 'Published',
    ];
    $statusOrder = array_keys($flow);
    $currentIndex = array_search($exam->status, $statusOrder, true);
    $reasonError = $errors->has('reason') || $errors->has('marks_close_date') || $errors->has('marks_open_date');

    $windowSet = $exam->marks_open_date
        && $exam->marks_close_date
        && ! $exam->marks_close_date->lt($exam->marks_open_date);
    $classIds = $exam->classes->pluck('class_id')->unique();
    $classCount = $classIds->count();
    $areaCount = $exam->subjects->count();
    $everyClassHasArea = $classCount > 0
        && $areaCount > 0
        && $classIds->diff($exam->subjects->pluck('class_id')->unique())->isEmpty();
    $readyToOpen = $windowSet && $everyClassHasArea;

    $gaps = [];
    if (! $windowSet) {
        $gaps[] = 'set both window dates';
    }
    if ($classCount === 0) {
        $gaps[] = 'choose at least one class';
    } elseif (! $everyClassHasArea) {
        $gaps[] = 'choose a learning area for every class';
    }

    $statusLine = match (true) {
        $exam->isDraft() => 'Teachers cannot enter marks yet.',
        $exam->isOpen() && ! $exam->windowHasStarted() => 'Teachers can enter marks from '.($exam->marks_open_date?->format('d M Y') ?? 'the open date').'.',
        $exam->isOpen() && $exam->windowHasEnded() => 'The marks window has ended. Teachers cannot change marks until it is extended.',
        $exam->isOpen() => 'Teachers can enter marks until '.($exam->marks_close_date?->format('d M Y') ?? 'the close date').'.',
        $exam->isClosed() => 'Mark entry is finished. Teachers cannot modify results.',
        $exam->isPublished() => 'Results are officially released. Changes need an authorised reopening.',
        default => '',
    };

    $checks = [
        ['label' => 'Marks window', 'ok' => $windowSet, 'href' => $exam->canEditCoreFields() ? route('exams.edit', $exam) : null],
        ['label' => 'At least one class', 'ok' => $classCount > 0, 'href' => '#exam-classes'],
        ['label' => 'Learning areas for each class', 'ok' => $everyClassHasArea, 'href' => '#exam-classes'],
    ];
@endphp

<div class="main-wrapper">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h4 class="mb-1">{{ $exam->name }}</h4>
                <p class="text-muted mb-0">
                    {{ $exam->assessmentType?->name }} · {{ $exam->term?->name }} · {{ $exam->academicYear?->name }}
                </p>
            </div>
            <div class="col-lg-6 text-lg-end mt-3 mt-lg-0 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('exams.index', ['academic_year_id' => $exam->academic_year_id]) }}" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
                @if($exam->canEditDetails())
                    <a href="{{ route('exams.edit', $exam) }}" class="btn btn-primary">
                        <i class="fa fa-edit me-2"></i>Edit
                    </a>
                @endif
                @unless($exam->isDraft())
                    <a href="{{ route('exams.marks.index', $exam) }}" class="btn btn-success">
                        <i class="fa fa-pencil me-2"></i>Open registers
                    </a>
                @endunless
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    @if($locked)
        <div class="notice notice-warning mb-4">
            <i class="fa fa-lock me-2"></i>
            This exam belongs to a closed academic year, so it is locked and cannot be changed.
        </div>
    @endif

    {{-- Status --}}
    <div class="card table-card mb-4">
        <div class="card-body form-body">
            <ol class="exam-stepper">
                @foreach($flow as $key => $label)
                    @php
                        $stepIndex = array_search($key, $statusOrder, true);
                        $stepClass = $exam->status === $key ? 'is-current' : ($currentIndex !== false && $stepIndex < $currentIndex ? 'is-done' : '');
                    @endphp
                    <li class="{{ $stepClass }}">
                        <span class="step-mark"></span>
                        {{ $label }}
                    </li>
                @endforeach
            </ol>
            <p class="exam-status-line">{{ $statusLine }}</p>

            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <div class="summary-label">Marks window</div>
                    <div class="summary-value">
                        @if($exam->marks_open_date && $exam->marks_close_date)
                            {{ $exam->marks_open_date->format('d M') }} – {{ $exam->marks_close_date->format('d M Y') }}
                        @else
                            <span class="text-muted description-empty">Not set</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Weight</div>
                    <div class="summary-value">
                        @if($exam->weight !== null)
                            {{ number_format((float) $exam->weight, 0) }}%
                        @else
                            <span class="text-muted description-empty">Reported separately</span>
                        @endif
                    </div>
                    @if($exam->weight !== null && $weightTotal['count'] > 0)
                        <div class="weight-note">
                            Term total {{ number_format($weightTotal['total'], 0) }}% across
                            {{ $weightTotal['count'] }} {{ \Illuminate\Support\Str::plural('exam', $weightTotal['count']) }}
                        </div>
                    @endif
                    <div class="weight-note">
                        Grading:
                        @if($gradingScheme)
                            {{ $gradingScheme->name }}@if(! $exam->grading_scheme_id) (school default)@endif
                        @else
                            <a href="{{ route('grading-schemes.index') }}">No scheme yet</a>
                        @endif
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Classes</div>
                    <div class="summary-value">{{ $classCount }}</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Learning areas</div>
                    <div class="summary-value">{{ $areaCount }}</div>
                </div>
            </div>

            @if($exam->description)
                <div class="mt-3 description-text">{{ $exam->description }}</div>
            @endif

            @if($exam->isDraft() && ! $locked)
                <ul class="exam-checklist">
                    @foreach($checks as $check)
                        <li class="{{ $check['ok'] ? 'is-done' : 'is-missing' }}">
                            <i class="fa {{ $check['ok'] ? 'fa-check' : 'fa-circle-o' }} me-1"></i>
                            @if(! $check['ok'] && $check['href'])
                                <a href="{{ $check['href'] }}">{{ $check['label'] }}</a>
                            @else
                                {{ $check['label'] }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @unless($locked)
                {{-- OPEN --}}
                @if($exam->isOpen())
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <form method="POST" action="{{ route('exams.close', $exam) }}" class="d-inline"
                              onsubmit="return confirm('Close this exam? Teachers will no longer be able to change marks.');">
                            @csrf
                            <button class="btn btn-warning">
                                <i class="fa fa-lock me-2"></i>Close exam
                            </button>
                        </form>
                        @if($hasAuthority)
                            <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#windowForm">
                                <i class="fa fa-calendar me-2"></i>Change marks window
                            </button>
                        @endif
                    </div>

                    @if($hasAuthority)
                        <div class="collapse {{ $reasonError ? 'show' : '' }} mt-3" id="windowForm">
                            <form method="POST" action="{{ route('exams.window', $exam) }}" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                @csrf
                                <div class="section-title">Extend or adjust the marks window</div>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Marks open</label>
                                        <input type="date" name="marks_open_date" class="form-control"
                                               value="{{ old('marks_open_date', optional($exam->marks_open_date)->toDateString()) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Marks close <span class="text-danger">*</span></label>
                                        <input type="date" name="marks_close_date" class="form-control" required
                                               value="{{ old('marks_close_date', optional($exam->marks_close_date)->toDateString()) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                                        <input type="text" name="reason" class="form-control" required maxlength="1000"
                                               placeholder="e.g. Teacher was away; Mathematics marks not submitted">
                                    </div>
                                </div>
                                <div class="form-hint mt-2">Applies to everyone on this exam. The change and your reason are recorded.</div>
                                <button class="btn btn-success mt-3"><i class="fa fa-save me-2"></i>Save new window</button>
                            </form>
                        </div>
                    @else
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Changing the marks window needs a headteacher or a user with the
                            "Can publish results" permission.
                        </div>
                    @endif
                @endif

                {{-- CLOSED --}}
                @if($exam->isClosed())
                    @if($hasAuthority)
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <form method="POST" action="{{ route('exams.publish', $exam) }}" class="d-inline"
                                  onsubmit="return confirm('Publish these results? They will be officially released.');">
                                @csrf
                                <button class="btn btn-success">
                                    <i class="fa fa-bullhorn me-2"></i>Publish results
                                </button>
                            </form>
                            <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#reopenForm">
                                <i class="fa fa-undo me-2"></i>Reopen for marks
                            </button>
                        </div>

                        <div class="collapse {{ $reasonError ? 'show' : '' }} mt-3" id="reopenForm">
                            <form method="POST" action="{{ route('exams.reopen', $exam) }}" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                @csrf
                                <div class="section-title">Reopen with a new marks window</div>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Marks open</label>
                                        <input type="date" name="marks_open_date" class="form-control"
                                               value="{{ old('marks_open_date', now()->toDateString()) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Marks close <span class="text-danger">*</span></label>
                                        <input type="date" name="marks_close_date" class="form-control" required
                                               value="{{ old('marks_close_date', now()->addDays(7)->toDateString()) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                                        <input type="text" name="reason" class="form-control" required maxlength="1000"
                                               placeholder="Why is this exam being reopened?">
                                    </div>
                                </div>
                                <button class="btn btn-success mt-3"><i class="fa fa-unlock me-2"></i>Reopen exam</button>
                            </form>
                        </div>
                    @else
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Publishing or reopening an exam needs a headteacher or a user with the
                            "Can publish results" permission. Ask for it to be granted under Admins.
                        </div>
                    @endif
                @endif

                {{-- PUBLISHED --}}
                @if($exam->isPublished())
                    @if($hasAuthority)
                        <button class="btn btn-light mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#unpublishForm">
                            <i class="fa fa-eye-slash me-2"></i>Unpublish
                        </button>

                        <div class="collapse {{ $reasonError ? 'show' : '' }} mt-3" id="unpublishForm">
                            <form method="POST" action="{{ route('exams.unpublish', $exam) }}" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                @csrf
                                <div class="section-title">Unpublish results</div>
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <input type="text" name="reason" class="form-control" required maxlength="1000"
                                       placeholder="Why must these results be withdrawn?">
                                <div class="form-hint mt-2">The exam returns to Closed. Reopen it afterwards if marks must change.</div>
                                <button class="btn btn-warning mt-3"><i class="fa fa-eye-slash me-2"></i>Unpublish exam</button>
                            </form>
                        </div>
                    @else
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Changes to a published exam need a headteacher or a user with the
                            "Can publish results" permission.
                        </div>
                    @endif
                @endif
            @endunless
        </div>
    </div>

    @unless($exam->isDraft())
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>Mark sheets</h5>
                    <a href="{{ route('exams.marks.index', $exam) }}" class="btn btn-sm btn-light">Open registers</a>
                </div>
            </div>
            <div class="card-body form-body">
                @if($exam->markSheets->isEmpty())
                    <span class="text-muted">No teacher has started a register yet.</span>
                @else
                    <span>{{ $exam->markSheets->count() }} {{ \Illuminate\Support\Str::plural('register', $exam->markSheets->count()) }} started.</span>
                @endif
            </div>
        </div>
    @endunless

    {{-- Classes & learning areas --}}
    <div class="card table-card mb-4" id="exam-classes">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fa fa-sitemap me-2"></i>Classes &amp; Learning Areas</h5>
                @unless($canEditStructure)
                    <span class="badge-method"><i class="fa fa-lock me-1"></i>Locked</span>
                @endunless
            </div>
        </div>

        <div class="card-body form-body">

            @if(count($classBlocks) === 0)
                <div class="text-center py-4 empty-state">
                    <i class="fa fa-inbox fa-3x mb-3"></i>
                    <p class="mb-2">No learning areas allocated for this academic year</p>
                    <small class="d-block mb-3">Allocate learning areas to classes first, then come back to set up this exam.</small>
                    <a href="{{ route('class-subjects.index', ['academic_year_id' => $exam->academic_year_id]) }}" class="btn btn-success">
                        <i class="fa fa-sitemap me-2"></i>Go to Class Allocation
                    </a>
                </div>
            @else
                @if(! $canEditStructure)
                    <p class="form-hint mb-3">
                        <i class="fa fa-lock me-1"></i>
                        @if($exam->hasMarks())
                            Marks already exist for this exam, so its structure is locked.
                        @elseif($locked)
                            This exam is locked because its academic year is closed.
                        @else
                            Classes and learning areas cannot change once an exam is closed or published.
                        @endif
                        Open a class to see its learning areas.
                    </p>

                    @php
                        $onExam = array_values(array_filter($classBlocks, fn ($block) => $block['selected']));
                        $formatMarks = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                    @endphp

                    @forelse($onExam as $block)
                        @php
                            $areas = array_values(array_filter($block['subjects'], fn ($subject) => $subject['selected']));
                            $chosenStreams = array_values(array_filter($block['streams'], fn ($stream) => $stream['selected']));
                        @endphp
                        <details class="class-fold">
                            <summary>
                                <span class="class-name">{{ $block['name'] }}</span>
                                <span class="class-fold-side">
                                    <span class="class-fold-meta">{{ count($areas) }} {{ \Illuminate\Support\Str::plural('learning area', count($areas)) }}</span>
                                    <i class="fa fa-chevron-down"></i>
                                </span>
                            </summary>
                            <div class="class-fold-body">
                                @if(count($block['streams']) > 0)
                                    <div class="form-hint mb-2">
                                        Streams:
                                        {{ count($chosenStreams) > 0 ? collect($chosenStreams)->pluck('name')->implode(', ') : 'all streams' }}
                                    </div>
                                @endif
                                @if(count($areas) === 0)
                                    <span class="text-muted">No learning areas on this class.</span>
                                @else
                                    <div class="area-chips">
                                        @foreach($areas as $subject)
                                            @php
                                                $marks = $subject['max_marks'] !== null ? $subject['max_marks'] : $subject['default_max'];
                                            @endphp
                                            <span class="area-chip">
                                                {{ $subject['name'] }}
                                                <span class="area-chip-marks">{{ $formatMarks($marks) }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </details>
                    @empty
                        <p class="text-muted mb-0">No classes are on this exam.</p>
                    @endforelse
                @else
                    <p class="form-hint mb-3">
                        Only learning areas allocated for {{ $exam->academicYear?->name }} can be examined.
                        Leave max marks blank to use the default.
                        @if(! $exam->isDraft())
                            Max marks stay frozen once the exam is opened.
                        @endif
                    </p>

                <form method="POST" action="{{ route('exams.configuration.update', $exam) }}" id="examConfigForm">
                    @csrf
                    @method('PUT')

                    @foreach($classBlocks as $block)
                        <div class="class-block {{ $block['selected'] ? '' : 'is-off' }}" data-class-block>
                            <div class="class-block-head">
                                <div class="form-check mb-0">
                                    <input class="form-check-input class-toggle" type="checkbox" name="classes[]"
                                           value="{{ $block['id'] }}" id="cls_{{ $block['id'] }}"
                                           @checked($block['selected']) @disabled(! $canEditStructure)>
                                    <label class="form-check-label class-name" for="cls_{{ $block['id'] }}">
                                        {{ $block['name'] }}
                                    </label>
                                </div>
                            </div>
                            <div class="class-block-body">
                                @if(count($block['streams']) > 0)
                                    <div class="mb-3">
                                        <div class="form-label mb-1">Streams</div>
                                        @foreach($block['streams'] as $stream)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox"
                                                       name="streams[{{ $block['id'] }}][]" value="{{ $stream['id'] }}"
                                                       id="st_{{ $block['id'] }}_{{ $stream['id'] }}"
                                                       @checked($stream['selected']) @disabled(! $canEditStructure)>
                                                <label class="form-check-label" for="st_{{ $block['id'] }}_{{ $stream['id'] }}">{{ $stream['name'] }}</label>
                                            </div>
                                        @endforeach
                                        <div class="form-hint">Leave all unticked to include every stream of this class.</div>
                                    </div>
                                @endif

                                <div class="form-label mb-1">Learning areas &amp; max marks</div>
                                @foreach($block['subjects'] as $subject)
                                    <div class="subject-row">
                                        <div class="form-check subject-pick mb-0">
                                            <input class="form-check-input" type="checkbox"
                                                   name="subjects[{{ $block['id'] }}][]" value="{{ $subject['id'] }}"
                                                   id="sub_{{ $block['id'] }}_{{ $subject['id'] }}"
                                                   @checked($subject['selected']) @disabled(! $canEditStructure)>
                                            <label class="form-check-label" for="sub_{{ $block['id'] }}_{{ $subject['id'] }}">
                                                {{ $subject['name'] }}
                                            </label>
                                        </div>
                                        <input type="number" step="0.01" min="1" max="9999"
                                               name="max_marks[{{ $block['id'] }}][{{ $subject['id'] }}]"
                                               class="form-control marks-input"
                                               value="{{ $subject['max_marks'] !== null ? rtrim(rtrim(number_format((float) $subject['max_marks'], 2, '.', ''), '0'), '.') : '' }}"
                                               placeholder="Default {{ rtrim(rtrim(number_format($subject['default_max'], 2, '.', ''), '0'), '.') }}"
                                               @disabled(! $canEditStructure)>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if($canEditStructure)
                        <div class="form-actions mt-3">
                            <button class="btn btn-success">
                                <i class="fa fa-save me-2"></i>Save classes &amp; learning areas
                            </button>
                        </div>
                    @endif
                </form>

                @if($exam->isDraft() && ! $locked)
                    <div class="form-actions mt-3" id="open-exam">
                        <form method="POST" action="{{ route('exams.open', $exam) }}" class="d-inline"
                              @if($readyToOpen) onsubmit="return confirm('Open this exam for mark entry? Max marks will be frozen.');" @endif>
                            @csrf
                            <button class="btn btn-success" @disabled(! $readyToOpen)>
                                <i class="fa fa-unlock me-2"></i>Open for marks
                            </button>
                        </form>
                        @if(! $readyToOpen && count($gaps) > 0)
                            <span class="form-hint">Before opening, {{ implode(' and ', $gaps) }}.</span>
                        @endif
                    </div>
                @endif
                @endif
            @endif
        </div>
    </div>

    {{-- History --}}
    <details class="exam-history">
        <summary>
            <span><i class="fa fa-history me-2"></i>History</span>
            <span class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark">{{ $changes->count() }}</span>
                <i class="fa fa-chevron-down"></i>
            </span>
        </summary>
        <div class="form-body">
            @forelse($changes as $change)
                <div class="audit-item">
                    <div class="audit-title">{{ $change->actionLabel() }}</div>
                    <div class="audit-meta">
                        {{ $change->created_at->format('d M Y H:i') }} · {{ $change->user?->displayName() ?? 'System' }}
                        @if($change->from_status && $change->to_status && $change->from_status !== $change->to_status)
                            · {{ ucfirst($change->from_status) }} → {{ ucfirst($change->to_status) }}
                        @endif
                    </div>
                    @if($change->new_close_date)
                        <div class="audit-meta">
                            Window:
                            {{ $change->old_open_date?->format('d M Y') ?? '—' }} – {{ $change->old_close_date?->format('d M Y') ?? '—' }}
                            →
                            {{ $change->new_open_date?->format('d M Y') ?? '—' }} – {{ $change->new_close_date->format('d M Y') }}
                        </div>
                    @endif
                    @if($change->reason)
                        <div class="audit-reason">{{ $change->reason }}</div>
                    @endif
                </div>
            @empty
                <p class="form-hint mb-0">No status changes yet.</p>
            @endforelse
        </div>
    </details>
</div>

<script>
(function () {
    document.querySelectorAll('[data-class-block]').forEach(function (block) {
        const toggle = block.querySelector('.class-toggle');
        if (!toggle) return;

        function sync() {
            block.classList.toggle('is-off', !toggle.checked);
            // Inputs of an unticked class are disabled so they are not submitted.
            block.querySelectorAll('.class-block-body input').forEach(function (el) {
                if (toggle.disabled) { el.disabled = true; return; }
                el.disabled = !toggle.checked;
            });
        }
        toggle.addEventListener('change', sync);
        sync();
    });
})();
</script>

@include('academic.exams._styles')

@endsection
