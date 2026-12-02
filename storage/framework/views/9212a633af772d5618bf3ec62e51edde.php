<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($student->full_name); ?></h4>
                <p class="text-muted mb-0"><?php echo e($student->admission); ?> · stored results, kept when the learner changes class</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId])); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Analysis
                </a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.results._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0"><?php echo e($group['heading']); ?></h5></div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Exam</th>
                            <th>Score</th>
                            <th>%</th>
                            <th>Grade</th>
                            <th>Weight</th>
                            <th>Position</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $group['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($row['class']); ?></td>
                                <td><?php echo e($row['subject']); ?></td>
                                <td><?php echo e($row['exam']); ?></td>
                                <td><?php echo e($row['entry']); ?></td>
                                <td><?php echo e($row['percentage']); ?></td>
                                <td><span class="grade-name"><?php echo e($row['grade']); ?></span></td>
                                <td><?php echo e($row['weight']); ?></td>
                                <td><?php echo e($row['position'] ?? '—'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php if($group['totals'] !== []): ?>
                <div class="card-body form-body">
                    <div class="summary-label mb-2">Weighted term total</div>
                    <?php $__currentLoopData = $group['totals']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-1">
                            <span class="grade-name"><?php echo e($total['subject']); ?></span>
                            <?php echo e($total['percentage']); ?>%
                            <?php if($total['grade']): ?> <?php echo e($total['grade']); ?> <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card table-card">
            <div class="card-body text-center py-4 empty-state">No approved results are stored for this learner yet.</div>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/learner.blade.php ENDPATH**/ ?>