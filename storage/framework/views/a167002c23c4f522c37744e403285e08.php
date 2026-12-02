<?php $__env->startSection('main'); ?>

<?php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
    $showPosition = collect($rows)->contains(fn ($row) => collect($row['learners'])->contains(fn ($learner) => $learner['position']));
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($subject->name); ?></h4>
                <p class="text-muted mb-0">Means by class for the selected term</p>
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

    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">
                        <a href="<?php echo e(route($routes['class'], ['class' => $row['class'], 'academic_year_id' => $yearId, 'term_id' => $termId])); ?>"><?php echo e($row['class']->name); ?></a>
                    </h5>
                    <span class="amount-text">Mean <?php echo e($fmt($row['mean'])); ?> · <?php echo e($row['graded']); ?> graded · <?php echo e($row['missing']); ?> missing</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Result</th>
                            <?php if($showPosition): ?>
                                <th>Position</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_2 = true; $__currentLoopData = $row['learners']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $learner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <tr>
                                <td>
                                    <a class="grade-name" href="<?php echo e(route($routes['learner'], $learner['student_id'])); ?>"><?php echo e($learner['name']); ?></a>
                                    <div class="description-text"><?php echo e($learner['admission']); ?></div>
                                </td>
                                <td>
                                    <div class="grade-name"><?php echo e($learner['primary']); ?></div>
                                    <div class="description-text"><?php echo e($learner['secondary']); ?></div>
                                </td>
                                <?php if($showPosition): ?>
                                    <td><?php echo e($learner['position'] ?? '—'); ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <tr>
                                <td colspan="<?php echo e($showPosition ? 3 : 2); ?>" class="text-center py-4 empty-state">No approved marks in this class yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card table-card">
            <div class="card-body text-center py-4 empty-state">This learning area is not on an exam for your classes this term.</div>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/subject.blade.php ENDPATH**/ ?>