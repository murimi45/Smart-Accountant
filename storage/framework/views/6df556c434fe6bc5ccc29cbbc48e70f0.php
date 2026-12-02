<div class="sidebar_blog_2">
    <h4>School</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa fa-tachometer"></i>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('listStudents')); ?>" class="<?php echo e(request()->is('student*', 'teachers*', 'admins*', 'accountants*') ? 'active' : ''); ?>">
                <i class="fa fa-users"></i>
                <span>Users</span>
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('academic.hub')); ?>" class="<?php echo e(request()->routeIs('academic.hub') || request()->is('academic/*') || request()->routeIs('subjects.*', 'exams.*', 'results.*', 'reports.*', 'attendance.index', 'grading-schemes.*') ? 'active' : ''); ?>">
                <i class="fa fa-graduation-cap"></i>
                <span>Academics</span>
            </a>
        </li>
        <?php if (\Illuminate\Support\Facades\Blade::check('module', 'accountant')): ?>
            <li>
                <a href="<?php echo e(route('invoices.index')); ?>" class="<?php echo e(request()->is('invoices*') ? 'active' : ''); ?>">
                    <i class="fa fa-credit-card-alt"></i>
                    <span>Finance</span>
                </a>
            </li>
        <?php endif; ?>
        <li>
            <a href="<?php echo e(route('settings.index')); ?>" class="<?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/partials/sidebar/admin.blade.php ENDPATH**/ ?>