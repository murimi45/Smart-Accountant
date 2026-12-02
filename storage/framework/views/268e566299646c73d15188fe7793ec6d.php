<?php
    $school = auth()->user()->school;
    $role = auth()->user()->role;
    $portal = match ($role) {
        'accountant' => 'Accountant',
        'teacher' => 'Teacher',
        'hr_manager' => 'HR',
        default => auth()->user()->is_headteacher ? 'Headteacher' : 'School admin',
    };
?>
<div class="sidebar_blog_1">
    <div class="sidebar_user_info">
        <div class="user_profle_side">
            <div class="user_img">
                <?php if($school?->logoUrl()): ?>
                    <img class="img-responsive" src="<?php echo e($school->logoUrl()); ?>" alt="<?php echo e($school->school_name); ?>" />
                <?php else: ?>
                    <span class="school-mark"><?php echo e(strtoupper(substr($school->school_name ?? 'S', 0, 1))); ?></span>
                <?php endif; ?>
            </div>
            <div class="user_info">
                <h6><?php echo e($school->school_name ?? 'School'); ?></h6>
                <p><?php echo e($portal); ?></p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/partials/sidebar/brand.blade.php ENDPATH**/ ?>