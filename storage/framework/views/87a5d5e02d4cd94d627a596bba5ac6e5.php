<?php $__env->startSection('main'); ?>

<div class="main-wrapper settings-page">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Structure</h4>
                <p class="mb-0">The school calendar and class list used by fees and academics</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('settings.index')); ?>" class="btn btn-light">Back to settings</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <?php $__currentLoopData = [
            ['Academic years', 'academic-years.index', 'fa-regular fa-calendar'],
            ['Terms', 'termlist', 'fa-solid fa-list-ol'],
            ['Classes', 'classlist', 'fa-solid fa-chalkboard'],
            ['Streams', 'streams.index', 'fa-solid fa-layer-group'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $route, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6">
                <a href="<?php echo e(route($route)); ?>" class="hub-card">
                    <span class="hub-icon"><i class="<?php echo e($icon); ?>"></i></span>
                    <span class="hub-copy">
                        <span class="hub-title"><?php echo e($title); ?></span>
                    </span>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php echo $__env->make('settings._theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/settings/structure.blade.php ENDPATH**/ ?>