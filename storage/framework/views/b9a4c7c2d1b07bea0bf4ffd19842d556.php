
<ul class="nav nav-pills subject-nav flex-wrap gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('subjects.hub') ? 'active' : ''); ?>"
           href="<?php echo e(route('subjects.hub')); ?>">
            <i class="fa fa-th-large me-2"></i>Overview
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('subjects.*') && !request()->routeIs('subjects.hub') ? 'active' : ''); ?>"
           href="<?php echo e(route('subjects.index')); ?>">
            <i class="fa fa-book me-2"></i>Learning Areas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('class-subjects.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('class-subjects.index')); ?>">
            <i class="fa fa-sitemap me-2"></i>Class Allocation
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('teacher-assignments.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('teacher-assignments.index')); ?>">
            <i class="fa fa-chalkboard-teacher me-2"></i>Teacher Assignments
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('class-teachers.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('class-teachers.index')); ?>">
            <i class="fa fa-user-tie me-2"></i>Class Teachers
        </a>
    </li>
</ul>

<?php if (! $__env->hasRenderedOnce('2b04c34d-11d1-4338-baba-57edefc5f555')): $__env->markAsRenderedOnce('2b04c34d-11d1-4338-baba-57edefc5f555'); ?>
<style>
/* Subjects Navigation Pills */
.subject-nav {
    --primary-color: #79c347;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-700: #374151;
    --border-radius: 8px;
}

.subject-nav .nav-link {
    background-color: var(--gray-100);
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    color: var(--gray-700);
    font-size: 14px;
    font-weight: 500;
    padding: 8px 16px;
    transition: all 0.2s;
}

.subject-nav .nav-link:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
    color: var(--gray-700);
}

.subject-nav .nav-link.active {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: #fff;
}

.subject-nav .nav-link:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.25);
}

/* Responsive Design */
@media (max-width: 768px) {
    .subject-nav .nav-link {
        padding: 6px 12px;
        font-size: 13px;
    }
}
</style>
<?php endif; ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/subjects/_nav.blade.php ENDPATH**/ ?>