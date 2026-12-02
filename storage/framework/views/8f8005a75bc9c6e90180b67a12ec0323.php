<?php $__env->startSection('main'); ?>

<?php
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
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h4 class="mb-1"><?php echo e($exam->name); ?></h4>
                <p class="text-muted mb-0">
                    <?php echo e($exam->assessmentType?->name); ?> · <?php echo e($exam->term?->name); ?> · <?php echo e($exam->academicYear?->name); ?>

                </p>
            </div>
            <div class="col-lg-6 text-lg-end mt-3 mt-lg-0 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="<?php echo e(route('exams.index', ['academic_year_id' => $exam->academic_year_id])); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
                <?php if($exam->canEditDetails()): ?>
                    <a href="<?php echo e(route('exams.edit', $exam)); ?>" class="btn btn-primary">
                        <i class="fa fa-edit me-2"></i>Edit
                    </a>
                <?php endif; ?>
                <?php if (! ($exam->isDraft())): ?>
                    <a href="<?php echo e(route('exams.marks.index', $exam)); ?>" class="btn btn-success">
                        <i class="fa fa-pencil me-2"></i>Open registers
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php if($locked): ?>
        <div class="notice notice-warning mb-4">
            <i class="fa fa-lock me-2"></i>
            This exam belongs to a closed academic year, so it is locked and cannot be changed.
        </div>
    <?php endif; ?>

    
    <div class="card table-card mb-4">
        <div class="card-body form-body">
            <ol class="exam-stepper">
                <?php $__currentLoopData = $flow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $stepIndex = array_search($key, $statusOrder, true);
                        $stepClass = $exam->status === $key ? 'is-current' : ($currentIndex !== false && $stepIndex < $currentIndex ? 'is-done' : '');
                    ?>
                    <li class="<?php echo e($stepClass); ?>">
                        <span class="step-mark"></span>
                        <?php echo e($label); ?>

                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <p class="exam-status-line"><?php echo e($statusLine); ?></p>

            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <div class="summary-label">Marks window</div>
                    <div class="summary-value">
                        <?php if($exam->marks_open_date && $exam->marks_close_date): ?>
                            <?php echo e($exam->marks_open_date->format('d M')); ?> – <?php echo e($exam->marks_close_date->format('d M Y')); ?>

                        <?php else: ?>
                            <span class="text-muted description-empty">Not set</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Weight</div>
                    <div class="summary-value">
                        <?php if($exam->weight !== null): ?>
                            <?php echo e(number_format((float) $exam->weight, 0)); ?>%
                        <?php else: ?>
                            <span class="text-muted description-empty">Reported separately</span>
                        <?php endif; ?>
                    </div>
                    <?php if($exam->weight !== null && $weightTotal['count'] > 0): ?>
                        <div class="weight-note">
                            Term total <?php echo e(number_format($weightTotal['total'], 0)); ?>% across
                            <?php echo e($weightTotal['count']); ?> <?php echo e(\Illuminate\Support\Str::plural('exam', $weightTotal['count'])); ?>

                        </div>
                    <?php endif; ?>
                    <div class="weight-note">
                        Grading:
                        <?php if($gradingScheme): ?>
                            <?php echo e($gradingScheme->name); ?><?php if(! $exam->grading_scheme_id): ?> (school default)<?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('grading-schemes.index')); ?>">No scheme yet</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Classes</div>
                    <div class="summary-value"><?php echo e($classCount); ?></div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="summary-label">Learning areas</div>
                    <div class="summary-value"><?php echo e($areaCount); ?></div>
                </div>
            </div>

            <?php if($exam->description): ?>
                <div class="mt-3 description-text"><?php echo e($exam->description); ?></div>
            <?php endif; ?>

            <?php if($exam->isDraft() && ! $locked): ?>
                <ul class="exam-checklist">
                    <?php $__currentLoopData = $checks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="<?php echo e($check['ok'] ? 'is-done' : 'is-missing'); ?>">
                            <i class="fa <?php echo e($check['ok'] ? 'fa-check' : 'fa-circle-o'); ?> me-1"></i>
                            <?php if(! $check['ok'] && $check['href']): ?>
                                <a href="<?php echo e($check['href']); ?>"><?php echo e($check['label']); ?></a>
                            <?php else: ?>
                                <?php echo e($check['label']); ?>

                            <?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>

            <?php if (! ($locked)): ?>
                
                <?php if($exam->isOpen()): ?>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <form method="POST" action="<?php echo e(route('exams.close', $exam)); ?>" class="d-inline"
                              onsubmit="return confirm('Close this exam? Teachers will no longer be able to change marks.');">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-warning">
                                <i class="fa fa-lock me-2"></i>Close exam
                            </button>
                        </form>
                        <?php if($hasAuthority): ?>
                            <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#windowForm">
                                <i class="fa fa-calendar me-2"></i>Change marks window
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if($hasAuthority): ?>
                        <div class="collapse <?php echo e($reasonError ? 'show' : ''); ?> mt-3" id="windowForm">
                            <form method="POST" action="<?php echo e(route('exams.window', $exam)); ?>" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                <?php echo csrf_field(); ?>
                                <div class="section-title">Extend or adjust the marks window</div>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Marks open</label>
                                        <input type="date" name="marks_open_date" class="form-control"
                                               value="<?php echo e(old('marks_open_date', optional($exam->marks_open_date)->toDateString())); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Marks close <span class="text-danger">*</span></label>
                                        <input type="date" name="marks_close_date" class="form-control" required
                                               value="<?php echo e(old('marks_close_date', optional($exam->marks_close_date)->toDateString())); ?>">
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
                    <?php else: ?>
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Changing the marks window needs a headteacher or a user with the
                            "Can publish results" permission.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if($exam->isClosed()): ?>
                    <?php if($hasAuthority): ?>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <form method="POST" action="<?php echo e(route('exams.publish', $exam)); ?>" class="d-inline"
                                  onsubmit="return confirm('Publish these results? They will be officially released.');">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-success">
                                    <i class="fa fa-bullhorn me-2"></i>Publish results
                                </button>
                            </form>
                            <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#reopenForm">
                                <i class="fa fa-undo me-2"></i>Reopen for marks
                            </button>
                        </div>

                        <div class="collapse <?php echo e($reasonError ? 'show' : ''); ?> mt-3" id="reopenForm">
                            <form method="POST" action="<?php echo e(route('exams.reopen', $exam)); ?>" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                <?php echo csrf_field(); ?>
                                <div class="section-title">Reopen with a new marks window</div>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Marks open</label>
                                        <input type="date" name="marks_open_date" class="form-control"
                                               value="<?php echo e(old('marks_open_date', now()->toDateString())); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Marks close <span class="text-danger">*</span></label>
                                        <input type="date" name="marks_close_date" class="form-control" required
                                               value="<?php echo e(old('marks_close_date', now()->addDays(7)->toDateString())); ?>">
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
                    <?php else: ?>
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Publishing or reopening an exam needs a headteacher or a user with the
                            "Can publish results" permission. Ask for it to be granted under Admins.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                
                <?php if($exam->isPublished()): ?>
                    <?php if($hasAuthority): ?>
                        <button class="btn btn-light mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#unpublishForm">
                            <i class="fa fa-eye-slash me-2"></i>Unpublish
                        </button>

                        <div class="collapse <?php echo e($reasonError ? 'show' : ''); ?> mt-3" id="unpublishForm">
                            <form method="POST" action="<?php echo e(route('exams.unpublish', $exam)); ?>" class="p-3" style="background:var(--gray-50);border-radius:8px;">
                                <?php echo csrf_field(); ?>
                                <div class="section-title">Unpublish results</div>
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <input type="text" name="reason" class="form-control" required maxlength="1000"
                                       placeholder="Why must these results be withdrawn?">
                                <div class="form-hint mt-2">The exam returns to Closed. Reopen it afterwards if marks must change.</div>
                                <button class="btn btn-warning mt-3"><i class="fa fa-eye-slash me-2"></i>Unpublish exam</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="notice notice-info mt-3">
                            <i class="fa fa-shield me-2"></i>
                            Changes to a published exam need a headteacher or a user with the
                            "Can publish results" permission.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (! ($exam->isDraft())): ?>
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>Mark sheets</h5>
                    <a href="<?php echo e(route('exams.marks.index', $exam)); ?>" class="btn btn-sm btn-light">Open registers</a>
                </div>
            </div>
            <div class="card-body form-body">
                <?php if($exam->markSheets->isEmpty()): ?>
                    <span class="text-muted">No teacher has started a register yet.</span>
                <?php else: ?>
                    <span><?php echo e($exam->markSheets->count()); ?> <?php echo e(\Illuminate\Support\Str::plural('register', $exam->markSheets->count())); ?> started.</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card table-card mb-4" id="exam-classes">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fa fa-sitemap me-2"></i>Classes &amp; Learning Areas</h5>
                <?php if (! ($canEditStructure)): ?>
                    <span class="badge-method"><i class="fa fa-lock me-1"></i>Locked</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-body form-body">

            <?php if(count($classBlocks) === 0): ?>
                <div class="text-center py-4 empty-state">
                    <i class="fa fa-inbox fa-3x mb-3"></i>
                    <p class="mb-2">No learning areas allocated for this academic year</p>
                    <small class="d-block mb-3">Allocate learning areas to classes first, then come back to set up this exam.</small>
                    <a href="<?php echo e(route('class-subjects.index', ['academic_year_id' => $exam->academic_year_id])); ?>" class="btn btn-success">
                        <i class="fa fa-sitemap me-2"></i>Go to Class Allocation
                    </a>
                </div>
            <?php else: ?>
                <?php if(! $canEditStructure): ?>
                    <p class="form-hint mb-3">
                        <i class="fa fa-lock me-1"></i>
                        <?php if($exam->hasMarks()): ?>
                            Marks already exist for this exam, so its structure is locked.
                        <?php elseif($locked): ?>
                            This exam is locked because its academic year is closed.
                        <?php else: ?>
                            Classes and learning areas cannot change once an exam is closed or published.
                        <?php endif; ?>
                        Open a class to see its learning areas.
                    </p>

                    <?php
                        $onExam = array_values(array_filter($classBlocks, fn ($block) => $block['selected']));
                        $formatMarks = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                    ?>

                    <?php $__empty_1 = true; $__currentLoopData = $onExam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $areas = array_values(array_filter($block['subjects'], fn ($subject) => $subject['selected']));
                            $chosenStreams = array_values(array_filter($block['streams'], fn ($stream) => $stream['selected']));
                        ?>
                        <details class="class-fold">
                            <summary>
                                <span class="class-name"><?php echo e($block['name']); ?></span>
                                <span class="class-fold-side">
                                    <span class="class-fold-meta"><?php echo e(count($areas)); ?> <?php echo e(\Illuminate\Support\Str::plural('learning area', count($areas))); ?></span>
                                    <i class="fa fa-chevron-down"></i>
                                </span>
                            </summary>
                            <div class="class-fold-body">
                                <?php if(count($block['streams']) > 0): ?>
                                    <div class="form-hint mb-2">
                                        Streams:
                                        <?php echo e(count($chosenStreams) > 0 ? collect($chosenStreams)->pluck('name')->implode(', ') : 'all streams'); ?>

                                    </div>
                                <?php endif; ?>
                                <?php if(count($areas) === 0): ?>
                                    <span class="text-muted">No learning areas on this class.</span>
                                <?php else: ?>
                                    <div class="area-chips">
                                        <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $marks = $subject['max_marks'] !== null ? $subject['max_marks'] : $subject['default_max'];
                                            ?>
                                            <span class="area-chip">
                                                <?php echo e($subject['name']); ?>

                                                <span class="area-chip-marks"><?php echo e($formatMarks($marks)); ?></span>
                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </details>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted mb-0">No classes are on this exam.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="form-hint mb-3">
                        Only learning areas allocated for <?php echo e($exam->academicYear?->name); ?> can be examined.
                        Leave max marks blank to use the default.
                        <?php if(! $exam->isDraft()): ?>
                            Max marks stay frozen once the exam is opened.
                        <?php endif; ?>
                    </p>

                <form method="POST" action="<?php echo e(route('exams.configuration.update', $exam)); ?>" id="examConfigForm">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <?php $__currentLoopData = $classBlocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="class-block <?php echo e($block['selected'] ? '' : 'is-off'); ?>" data-class-block>
                            <div class="class-block-head">
                                <div class="form-check mb-0">
                                    <input class="form-check-input class-toggle" type="checkbox" name="classes[]"
                                           value="<?php echo e($block['id']); ?>" id="cls_<?php echo e($block['id']); ?>"
                                           <?php if($block['selected']): echo 'checked'; endif; ?> <?php if(! $canEditStructure): echo 'disabled'; endif; ?>>
                                    <label class="form-check-label class-name" for="cls_<?php echo e($block['id']); ?>">
                                        <?php echo e($block['name']); ?>

                                    </label>
                                </div>
                            </div>
                            <div class="class-block-body">
                                <?php if(count($block['streams']) > 0): ?>
                                    <div class="mb-3">
                                        <div class="form-label mb-1">Streams</div>
                                        <?php $__currentLoopData = $block['streams']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox"
                                                       name="streams[<?php echo e($block['id']); ?>][]" value="<?php echo e($stream['id']); ?>"
                                                       id="st_<?php echo e($block['id']); ?>_<?php echo e($stream['id']); ?>"
                                                       <?php if($stream['selected']): echo 'checked'; endif; ?> <?php if(! $canEditStructure): echo 'disabled'; endif; ?>>
                                                <label class="form-check-label" for="st_<?php echo e($block['id']); ?>_<?php echo e($stream['id']); ?>"><?php echo e($stream['name']); ?></label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <div class="form-hint">Leave all unticked to include every stream of this class.</div>
                                    </div>
                                <?php endif; ?>

                                <div class="form-label mb-1">Learning areas &amp; max marks</div>
                                <?php $__currentLoopData = $block['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="subject-row">
                                        <div class="form-check subject-pick mb-0">
                                            <input class="form-check-input" type="checkbox"
                                                   name="subjects[<?php echo e($block['id']); ?>][]" value="<?php echo e($subject['id']); ?>"
                                                   id="sub_<?php echo e($block['id']); ?>_<?php echo e($subject['id']); ?>"
                                                   <?php if($subject['selected']): echo 'checked'; endif; ?> <?php if(! $canEditStructure): echo 'disabled'; endif; ?>>
                                            <label class="form-check-label" for="sub_<?php echo e($block['id']); ?>_<?php echo e($subject['id']); ?>">
                                                <?php echo e($subject['name']); ?>

                                            </label>
                                        </div>
                                        <input type="number" step="0.01" min="1" max="9999"
                                               name="max_marks[<?php echo e($block['id']); ?>][<?php echo e($subject['id']); ?>]"
                                               class="form-control marks-input"
                                               value="<?php echo e($subject['max_marks'] !== null ? rtrim(rtrim(number_format((float) $subject['max_marks'], 2, '.', ''), '0'), '.') : ''); ?>"
                                               placeholder="Default <?php echo e(rtrim(rtrim(number_format($subject['default_max'], 2, '.', ''), '0'), '.')); ?>"
                                               <?php if(! $canEditStructure): echo 'disabled'; endif; ?>>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($canEditStructure): ?>
                        <div class="form-actions mt-3">
                            <button class="btn btn-success">
                                <i class="fa fa-save me-2"></i>Save classes &amp; learning areas
                            </button>
                        </div>
                    <?php endif; ?>
                </form>

                <?php if($exam->isDraft() && ! $locked): ?>
                    <div class="form-actions mt-3" id="open-exam">
                        <form method="POST" action="<?php echo e(route('exams.open', $exam)); ?>" class="d-inline"
                              <?php if($readyToOpen): ?> onsubmit="return confirm('Open this exam for mark entry? Max marks will be frozen.');" <?php endif; ?>>
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-success" <?php if(! $readyToOpen): echo 'disabled'; endif; ?>>
                                <i class="fa fa-unlock me-2"></i>Open for marks
                            </button>
                        </form>
                        <?php if(! $readyToOpen && count($gaps) > 0): ?>
                            <span class="form-hint">Before opening, <?php echo e(implode(' and ', $gaps)); ?>.</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    
    <details class="exam-history">
        <summary>
            <span><i class="fa fa-history me-2"></i>History</span>
            <span class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark"><?php echo e($changes->count()); ?></span>
                <i class="fa fa-chevron-down"></i>
            </span>
        </summary>
        <div class="form-body">
            <?php $__empty_1 = true; $__currentLoopData = $changes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $change): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="audit-item">
                    <div class="audit-title"><?php echo e($change->actionLabel()); ?></div>
                    <div class="audit-meta">
                        <?php echo e($change->created_at->format('d M Y H:i')); ?> · <?php echo e($change->user?->displayName() ?? 'System'); ?>

                        <?php if($change->from_status && $change->to_status && $change->from_status !== $change->to_status): ?>
                            · <?php echo e(ucfirst($change->from_status)); ?> → <?php echo e(ucfirst($change->to_status)); ?>

                        <?php endif; ?>
                    </div>
                    <?php if($change->new_close_date): ?>
                        <div class="audit-meta">
                            Window:
                            <?php echo e($change->old_open_date?->format('d M Y') ?? '—'); ?> – <?php echo e($change->old_close_date?->format('d M Y') ?? '—'); ?>

                            →
                            <?php echo e($change->new_open_date?->format('d M Y') ?? '—'); ?> – <?php echo e($change->new_close_date->format('d M Y')); ?>

                        </div>
                    <?php endif; ?>
                    <?php if($change->reason): ?>
                        <div class="audit-reason"><?php echo e($change->reason); ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="form-hint mb-0">No status changes yet.</p>
            <?php endif; ?>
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

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/show.blade.php ENDPATH**/ ?>