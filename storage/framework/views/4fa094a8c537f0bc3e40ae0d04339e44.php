<?php $__env->startSection('main'); ?>

<?php
    $statusBadge = fn ($s) => match ($s) {
        'open' => 'badge-success',
        'closed' => 'badge-warning',
        'published' => 'badge-info',
        default => 'badge-muted',
    };
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Exams</h4>
                <p class="text-muted mb-0">
                    Assessments that apply to your classes and learning areas
                    <?php if($currentYear): ?> · <?php echo e($currentYear->name); ?> <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="notice notice-info mb-4">
        <i class="fa fa-info-circle me-2"></i>
        You can enter or change marks while an exam is <strong>Open</strong> and today is inside its marks window.
        Open <a href="<?php echo e(route('teacher.marks.index')); ?>">Marks</a> to fill in a register.
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $exam = $item['exam']; ?>
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">
                        <i class="fa fa-file-text-o me-2"></i><?php echo e($exam->name); ?>

                    </h5>
                    <span class="badge <?php echo e($statusBadge($exam->status)); ?>"><?php echo e($exam->effectiveState()); ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="p-3 d-flex flex-wrap gap-4 border-bottom" style="border-color: var(--gray-100) !important;">
                    <div>
                        <div class="summary-label">Type</div>
                        <div class="summary-value"><?php echo e($exam->assessmentType?->name); ?></div>
                    </div>
                    <div>
                        <div class="summary-label">Term</div>
                        <div class="summary-value"><?php echo e($exam->term?->name); ?></div>
                    </div>
                    <div>
                        <div class="summary-label">Marks window</div>
                        <div class="summary-value">
                            <?php if($exam->marks_open_date && $exam->marks_close_date): ?>
                                <?php echo e($exam->marks_open_date->format('d M')); ?> – <?php echo e($exam->marks_close_date->format('d M Y')); ?>

                            <?php else: ?>
                                <span class="text-muted description-empty">Not set</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Class / Stream</th>
                                <th>Learning Area</th>
                                <th>Max Marks</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $item['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="grade-icon"><?php echo e(strtoupper(substr($row['class_stream'] ?: '?', 0, 1))); ?></div>
                                            <div class="ms-3"><div class="grade-name"><?php echo e($row['class_stream']); ?></div></div>
                                        </div>
                                    </td>
                                    <td><span class="subject-text"><?php echo e($row['subject']); ?></span></td>
                                    <td><span class="marks-text"><?php echo e($row['max_marks'] !== null ? number_format($row['max_marks'], 0) : '—'); ?></span></td>
                                    <td class="text-end">
                                        <?php if($exam->acceptsMarks() || ! empty($row['class_id'])): ?>
                                            <a class="btn btn-sm <?php echo e($exam->acceptsMarks() ? 'btn-success' : 'btn-light'); ?>"
                                               href="<?php echo e(route('teacher.marks.show', ['exam' => $exam, 'class' => $row['class_id'], 'subject' => $row['subject_id'], 'stream' => $row['stream_id']])); ?>">
                                                <?php echo e($exam->acceptsMarks() ? 'Enter marks' : 'View'); ?>

                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card table-card">
            <div class="card-body">
                <div class="empty-state text-center py-5">
                    <i class="fa fa-inbox fa-3x mb-3"></i>
                    <p class="mb-2">No exams for your classes yet</p>
                    <small class="d-block">
                        Exams appear here once your administrator opens them for the classes and
                        learning areas you teach.
                    </small>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<style>
.marks-text {
    color: var(--gray-700);
    font-weight: 600;
    font-size: 14px;
}
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.teacher', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/teacher/exams.blade.php ENDPATH**/ ?>