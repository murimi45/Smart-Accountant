<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($module['title']); ?></h4>
                <p class="text-muted mb-0"><?php echo e($module['description']); ?></p>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body text-center py-5">
            <i class="fa fa-tools fa-3x text-muted mb-3"></i>
            <h5>Coming in <?php echo e($module['stage']); ?></h5>
            <p class="text-muted mb-0">
                This CBC academic module is planned and reserved in navigation.
                It will be implemented in the next development stages.
            </p>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/placeholder.blade.php ENDPATH**/ ?>