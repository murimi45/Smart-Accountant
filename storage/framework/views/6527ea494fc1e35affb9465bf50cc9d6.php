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
                <h4 class="mb-1"><?php echo e($exam->name); ?></h4>
                <p class="text-muted mb-0">Mark sheets submitted by teachers</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('exams.show', $exam)); ?>" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back to exam</a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-list me-2"></i>Registers</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Entered</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $sheet = $row['sheet']; ?>
                            <tr>
                                <td><?php echo e($sheet->classStreamLabel()); ?></td>
                                <td><?php echo e($sheet->subject?->name); ?></td>
                                <td><?php echo e($row['entered']); ?> of <?php echo e($row['total']); ?></td>
                                <td><span class="badge <?php echo e($statusBadge($sheet->status)); ?>"><?php echo e($sheet->statusLabel()); ?></span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="<?php echo e(route('exams.marks.show', [$exam, $sheet])); ?>">Open</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 empty-state">
                                    <p class="mb-0">No teacher has started a mark register for this exam.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/marks.blade.php ENDPATH**/ ?>