<?php $__env->startSection('main'); ?>

<?php
    $statusBadge = fn ($s) => match ($s) {
        'submitted', 'approved', 'published' => 'badge-success',
        'under_review', 'locked' => 'badge-warning',
        'returned' => 'badge-info',
        default => 'badge-muted',
    };
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($subject->name); ?></h4>
                <p class="text-muted mb-0">
                    <?php echo e($exam->name); ?> · <?php echo e($class->name); ?><?php echo e($sheet?->stream ? ' '.$sheet->stream->name : ''); ?>

                    · out of <?php echo e(rtrim(rtrim(number_format((float) $maxMarks, 2, '.', ''), '0'), '.')); ?>

                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <?php if($layout === 'layouts.teacher'): ?>
                    <a href="<?php echo e(route('teacher.marks.index')); ?>" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
                <?php else: ?>
                    <a href="<?php echo e(route('exams.marks.index', $exam)); ?>" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if($layout === 'layouts.app'): ?>
        <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>Mark register</h5>
                <span class="badge <?php echo e($sheet ? $statusBadge($sheet->status) : 'badge-muted'); ?>">
                    <?php echo e($sheet ? $sheet->statusLabel() : 'Not started'); ?>

                </span>
            </div>
        </div>
        <div class="card-body form-body">
            <div class="d-flex flex-wrap gap-4 mb-3">
                <div>
                    <div class="summary-label">Entered</div>
                    <div class="summary-value"><?php echo e($entered); ?> of <?php echo e($total); ?></div>
                </div>
                <div>
                    <div class="summary-label">Still missing</div>
                    <div class="summary-value"><?php echo e($missing->count()); ?></div>
                </div>
                <?php if($showGrades && $subjectMean !== null): ?>
                    <div>
                        <div class="summary-label">Subject mean</div>
                        <div class="summary-value"><?php echo e(\App\Models\ExamResult::formatNumber($subjectMean)); ?>%</div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($sheet?->status === 'returned' && $sheet->return_reason): ?>
                <div class="notice notice-warning mb-3">
                    <i class="fa fa-undo me-2"></i>Returned for correction: <?php echo e($sheet->return_reason); ?>

                </div>
            <?php endif; ?>

            <?php if($missing->isNotEmpty()): ?>
                <div class="notice notice-info mb-3">
                    <i class="fa fa-user-o me-2"></i>
                    Still missing:
                    <?php echo e($missing->map(fn ($row) => $row->student?->full_name)->filter()->take(12)->implode(', ')); ?><?php if($missing->count() > 12): ?>…<?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if(! $editable && (! $sheet || $sheet->isEditable())): ?>
                <div class="notice notice-info mb-3">
                    <i class="fa fa-info-circle me-2"></i>
                    Marks can be entered only while this exam is open and today is inside the marks window.
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e($editable ? $routes['save'] : '#'); ?>">
                <?php echo csrf_field(); ?>
                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th style="width: 160px;">Entry</th>
                                <th style="width: 140px;">Score</th>
                                <?php if($showGrades): ?>
                                    <th style="width: 140px;">Grade</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $learners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $learner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $saved = $marks->get($learner->id);
                                    $entry = old('entries.'.$learner->id.'.entry', $saved->entry ?? 'missing');
                                    $score = old('entries.'.$learner->id.'.score', $saved && $saved->score !== null ? rtrim(rtrim(number_format((float) $saved->score, 2, '.', ''), '0'), '.') : '');
                                ?>
                                <tr>
                                    <td>
                                        <div class="grade-name"><?php echo e($learner->student?->full_name); ?></div>
                                        <div class="description-text"><?php echo e($learner->student?->admission); ?></div>
                                    </td>
                                    <td>
                                        <select name="entries[<?php echo e($learner->id); ?>][entry]" class="form-select entry-select" <?php if(! $editable): echo 'disabled'; endif; ?>>
                                            <?php $__currentLoopData = \App\Models\ExamMark::ENTRIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($value); ?>" <?php if($entry === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="1" min="0" max="<?php echo e($maxMarks); ?>"
                                               name="entries[<?php echo e($learner->id); ?>][score]"
                                               class="form-control no-wheel score-input"
                                               value="<?php echo e($score); ?>"
                                               <?php if(! $editable || $entry !== 'mark'): echo 'disabled'; endif; ?>>
                                    </td>
                                    <?php if($showGrades): ?>
                                        <?php $result = $resultsByStudent->get($learner->student_id); ?>
                                        <td>
                                            <?php if($result && $result->entry === 'mark'): ?>
                                                <div class="grade-name"><?php echo e($result->grade_label ?? '—'); ?></div>
                                                <div class="description-text">
                                                    <?php echo e(\App\Models\ExamResult::formatNumber($result->percentage)); ?>%
                                                    <?php if($result->position): ?> · pos <?php echo e($result->position); ?> <?php endif; ?>
                                                </div>
                                            <?php elseif($result): ?>
                                                <span class="description-text"><?php echo e(\App\Models\ExamMark::ENTRIES[$result->entry] ?? $result->entry); ?></span>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e($showGrades ? 4 : 3); ?>" class="text-center py-4 empty-state">
                                        No active learners are enrolled in this class for <?php echo e($exam->term?->name); ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($editable): ?>
                    <div class="form-actions mt-3">
                        <button class="btn btn-light" formaction="<?php echo e($routes['save']); ?>"><i class="fa fa-save me-2"></i>Save draft</button>
                        <button class="btn btn-success" formaction="<?php echo e($routes['submit']); ?>"><i class="fa fa-paper-plane me-2"></i>Submit</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if($sheet && $canModerate && $sheet->status === 'submitted'): ?>
        <form method="POST" action="<?php echo e($routes['review']); ?>" class="mb-3">
            <?php echo csrf_field(); ?>
            <button class="btn btn-primary"><i class="fa fa-search me-2"></i>Take for review</button>
        </form>
    <?php endif; ?>

    <?php if($sheet && $canModerate && $sheet->status === 'under_review'): ?>
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0">Return for correction</h5></div>
            <div class="card-body form-body">
                <form method="POST" action="<?php echo e($routes['return']); ?>">
                    <?php echo csrf_field(); ?>
                    <label class="form-label">Reason</label>
                    <input type="text" name="reason" class="form-control" required maxlength="1000" placeholder="What must the teacher correct?">
                    <button class="btn btn-warning mt-3"><i class="fa fa-undo me-2"></i>Return marks</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if($sheet && $hasAuthority): ?>
        <div class="d-flex flex-wrap gap-2">
            <?php if($sheet->status === 'under_review'): ?>
                <form method="POST" action="<?php echo e($routes['approve']); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-success"><i class="fa fa-check me-2"></i>Approve</button>
                </form>
            <?php endif; ?>
            <?php if($sheet->status === 'approved'): ?>
                <form method="POST" action="<?php echo e($routes['lock']); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-warning"><i class="fa fa-lock me-2"></i>Lock</button>
                </form>
            <?php endif; ?>
            <?php if($sheet->status === 'locked'): ?>
                <form method="POST" action="<?php echo e($routes['publish']); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-success"><i class="fa fa-bullhorn me-2"></i>Publish marks</button>
                </form>
            <?php endif; ?>
            <?php if(in_array($sheet->status, ['approved', 'locked', 'published'], true)): ?>
                <form method="POST" action="<?php echo e($routes['reopen']); ?>" class="d-flex flex-wrap gap-2 align-items-center">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="reason" class="form-control" required maxlength="1000" placeholder="Reason for reopening" style="max-width: 320px;">
                    <button class="btn btn-light"><i class="fa fa-unlock me-2"></i>Reopen</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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

<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/marks/sheet.blade.php ENDPATH**/ ?>