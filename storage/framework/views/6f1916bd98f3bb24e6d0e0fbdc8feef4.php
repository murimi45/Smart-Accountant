<?php $__env->startSection('main'); ?>

<?php
    $fmt = fn ($value) => $value === null ? '—' : \App\Models\ExamResult::formatNumber($value).'%';
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Grading &amp; performance</h4>
                <p class="text-muted mb-0">Approved marks, grades and means for the selected term</p>
            </div>
            <?php if($routes['recalculate'] && $yearId && $termId): ?>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <form method="POST" action="<?php echo e(route($routes['recalculate'])); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="academic_year_id" value="<?php echo e($yearId); ?>">
                        <input type="hidden" name="term_id" value="<?php echo e($termId); ?>">
                        <button class="btn btn-light"><i class="fa fa-refresh me-2"></i>Recalculate grades</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $__env->make('academic.results._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.results._filters', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php if(isset($hasSchemes) && ! $hasSchemes && $routes['recalculate']): ?>
        <div class="notice notice-warning mb-4">
            <i class="fa fa-exclamation-triangle me-2"></i>
            Percentages can be calculated, but grades stay blank until you
            <a href="<?php echo e(route('grading-schemes.index')); ?>">add a grading scheme</a>.
        </div>
    <?php endif; ?>

    <?php if(($matches ?? collect())->isNotEmpty()): ?>
        <div class="card table-card mb-4">
            <div class="card-header"><h5 class="mb-0">Matching learners</h5></div>
            <div class="card-body">
                <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="d-block mb-1" href="<?php echo e(route($routes['learner'], $student)); ?>"><?php echo e($student->full_name); ?> <span class="text-muted"><?php echo e($student->admission); ?></span></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php elseif(($q ?? '') !== ''): ?>
        <div class="notice notice-info mb-4">No learner matched that search.</div>
    <?php endif; ?>

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-th-large me-2"></i>Classes</h5>
        </div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Learning areas</th>
                        <th>Learners with marks</th>
                        <th>Class mean</th>
                        <th>Missing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a class="grade-name" href="<?php echo e(route($routes['class'], ['class' => $row['class'], 'academic_year_id' => $yearId, 'term_id' => $termId])); ?>">
                                    <?php echo e($row['class']->name); ?>

                                </a>
                            </td>
                            <td><?php echo e($row['subjects']); ?></td>
                            <td><?php echo e($row['graded']); ?></td>
                            <td><span class="amount-text"><?php echo e($fmt($row['mean'])); ?></span></td>
                            <td><?php echo e($row['missing']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">
                                No classes have an exam in this term yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <p class="form-hint mt-3 mb-0">Class mean is the average of each learner's subject percentages. Where an exam has a weight, those exams are combined first.</p>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/index.blade.php ENDPATH**/ ?>