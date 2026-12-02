<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Edit <?php echo e($scheme->name); ?></h4>
                <p class="text-muted mb-0">Changing boundaries recalculates approved results that use this scheme.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('grading-schemes.index')); ?>" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('grading-schemes.update', $scheme)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('academic.grading._fields', ['scheme' => $scheme], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('academic.grading._bands', ['bands' => $scheme->bands], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="form-actions mt-3">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Update scheme</button>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('grading-schemes.destroy', $scheme)); ?>" onsubmit="return confirm('Remove this grading scheme?');">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button class="btn btn-light text-danger"><i class="fa fa-trash me-2"></i>Delete scheme</button>
    </form>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/grading/scheme-edit.blade.php ENDPATH**/ ?>