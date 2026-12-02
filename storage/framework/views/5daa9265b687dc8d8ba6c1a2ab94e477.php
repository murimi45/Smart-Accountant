<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Missing marks</h4>
                <p class="text-muted mb-0"><?php echo e($report['total']); ?> <?php echo e(\Illuminate\Support\Str::plural('gap', $report['total'])); ?> where a learner has no approved mark, absence or exemption</p>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.results._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.results._filters', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
                    <?php $__empty_1 = true; $__currentLoopData = $report['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="grade-name"><?php echo e($row['learner']); ?></div>
                                <div class="description-text"><?php echo e($row['admission']); ?></div>
                            </td>
                            <td><?php echo e($row['class']); ?></td>
                            <td><?php echo e($row['subject']); ?></td>
                            <td><?php echo e($row['exam']); ?></td>
                            <td><?php echo e($row['reason']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">Every learner on an open exam has an approved mark, absence or exemption.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($report['total'] > count($report['rows'])): ?>
        <p class="form-hint mt-3">Showing the first <?php echo e(count($report['rows'])); ?> of <?php echo e($report['total']); ?>.</p>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/missing.blade.php ENDPATH**/ ?>