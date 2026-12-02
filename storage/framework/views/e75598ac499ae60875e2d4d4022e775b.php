<div class="topbar">
    <nav class="navbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <button type="button" class="sidebar_toggle" id="sidebarCollapse" aria-label="Toggle menu">
                <i class="fa fa-bars"></i>
            </button>
            <span class="topbar-school"><?php echo e(auth()->user()->school->school_name ?? 'School'); ?></span>
        </div>

        <div class="dropdown account-menu">
            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo e(auth()->user()->displayName()); ?>

            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?php echo e(route('account.edit')); ?>">Account</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="<?php echo e(route('logout.and.login')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item">Sign out</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/partials/topbar.blade.php ENDPATH**/ ?>