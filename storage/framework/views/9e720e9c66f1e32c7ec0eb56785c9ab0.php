<?php $__env->startSection('main'); ?>

<div class="main-wrapper settings-page">
    <div class="page-header mb-4">
        <h4 class="mb-1">Settings</h4>
        <p class="mb-0">School configuration. Password changes stay under Account.</p>
    </div>

    <div class="row g-3">
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin', 'superadmin')): ?>
            <?php $__currentLoopData = [
                ['School', 'Name, logo, motto, address and phone', 'settings.school', 'fa-solid fa-building-columns'],
                ['Structure', 'Academic years, terms, classes and streams', 'settings.structure', 'fa-regular fa-calendar'],
                ['Report cards', 'What to print, signatures and the fee rule', 'report-settings.edit', 'fa-solid fa-address-card'],
                ['Attendance', 'How the register is counted', 'attendance-settings.edit', 'fa-regular fa-square-check'],
                ['Payments', 'Payment channels', 'payment_channels.index', 'fa-solid fa-gear'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $text, $route, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-xl-4">
                    <a href="<?php echo e(route($route)); ?>" class="hub-card">
                        <span class="hub-icon"><i class="<?php echo e($icon); ?>"></i></span>
                        <span class="hub-copy">
                            <span class="hub-title"><?php echo e($title); ?></span>
                            <span class="hub-text"><?php echo e($text); ?></span>
                        </span>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'accountant')): ?>
            <?php $__currentLoopData = [
                ['Income categories', 'Groups for other income', 'income_categories.index', 'fa-solid fa-chart-line'],
                ['Expense categories', 'Groups for school spending', 'expense_categories.index', 'fa-solid fa-cart-shopping'],
                ['Chart of accounts', 'Ledger account names', 'accounts.index', 'fa-solid fa-book'],
                ['Fee reminders', 'When overdue fee SMS goes out', 'reminders.edit', 'fa-regular fa-envelope'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $text, $route, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-xl-4">
                    <a href="<?php echo e(route($route)); ?>" class="hub-card">
                        <span class="hub-icon"><i class="<?php echo e($icon); ?>"></i></span>
                        <span class="hub-copy">
                            <span class="hub-title"><?php echo e($title); ?></span>
                            <span class="hub-text"><?php echo e($text); ?></span>
                        </span>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
</div>

<?php echo $__env->make('settings._theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/settings/index.blade.php ENDPATH**/ ?>