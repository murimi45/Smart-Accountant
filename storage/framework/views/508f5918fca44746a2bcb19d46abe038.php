<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h4 class="mb-1">Grading schemes</h4>
                <p class="text-muted mb-0">Boundaries for letters, points or CBC levels. Rankings are off unless you turn them on.</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <form method="POST" action="<?php echo e(route('grading-schemes.defaults')); ?>" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-light"><i class="fa fa-magic me-2"></i>Add suggested schemes</button>
                </form>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Schemes</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Bands</th>
                        <th>Rankings</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $schemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scheme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="grade-name"><?php echo e($scheme->name); ?></div>
                                <?php if($scheme->is_default): ?><div class="description-text">Default for this type</div><?php endif; ?>
                            </td>
                            <td><?php echo e($scheme->kindLabel()); ?></td>
                            <td><?php echo e($scheme->bands_count); ?></td>
                            <td><?php echo e($scheme->allowsRankings() ? 'On' : 'Off'); ?></td>
                            <td><?php echo e(ucfirst($scheme->status)); ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-light" href="<?php echo e(route('grading-schemes.edit', $scheme)); ?>">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 empty-state">No grading schemes yet. Add one below, or start from the suggested set.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">New scheme</h5></div>
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('grading-schemes.store')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('academic.grading._fields', ['scheme' => null, 'lockedKind' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('academic.grading._bands', ['bands' => []], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="form-actions mt-3">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/grading/schemes.blade.php ENDPATH**/ ?>