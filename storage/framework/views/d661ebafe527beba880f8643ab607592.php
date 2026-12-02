<?php $__env->startSection('main'); ?>

<?php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($class->name); ?></h4>
                <p class="text-muted mb-0">
                    Class mean <?php echo e($fmt($report['class_mean'])); ?>

                    <?php if($report['rankings']): ?>
                        · positions are on because the grading scheme allows them
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId])); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>All classes
                </a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.results._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Subject means</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learning area</th>
                        <th>Mean</th>
                        <th>Graded</th>
                        <th>Missing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $report['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a class="grade-name" href="<?php echo e(route($routes['subject'], ['subject' => $subject['id'], 'academic_year_id' => $yearId, 'term_id' => $termId])); ?>">
                                    <?php echo e($subject['name']); ?>

                                </a>
                            </td>
                            <td><span class="amount-text"><?php echo e($fmt($subject['mean'])); ?></span></td>
                            <td><?php echo e($subject['graded']); ?></td>
                            <td><?php echo e($subject['missing']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 empty-state">No learning areas in this class for the term.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">Learners</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learner</th>
                        <?php $__currentLoopData = $report['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th><?php echo e($subject['name']); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th>Mean</th>
                        <?php if($report['rankings']): ?>
                            <th>Position</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $report['learners']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $learner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a class="grade-name" href="<?php echo e(route($routes['learner'], $learner['student_id'])); ?>"><?php echo e($learner['name']); ?></a>
                                <div class="description-text"><?php echo e($learner['admission']); ?></div>
                            </td>
                            <?php $__currentLoopData = $learner['cells']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td>
                                    <div class="grade-name"><?php echo e($cell['primary']); ?></div>
                                    <?php if($cell['secondary'] !== ''): ?>
                                        <div class="description-text">
                                            <?php echo e($cell['secondary']); ?>

                                            <?php if($cell['position']): ?> · pos <?php echo e($cell['position']); ?> <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($cell['detail'] !== ''): ?>
                                        <div class="description-text"><?php echo e($cell['detail']); ?></div>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td><span class="amount-text"><?php echo e($fmt($learner['mean'])); ?></span></td>
                            <?php if($report['rankings']): ?>
                                <td><?php echo e($learner['position'] ?? '—'); ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(2 + count($report['subjects'])); ?>" class="text-center py-4 empty-state">No learners are enrolled for this term.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/class.blade.php ENDPATH**/ ?>