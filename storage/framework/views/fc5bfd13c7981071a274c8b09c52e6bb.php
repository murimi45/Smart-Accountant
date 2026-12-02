
<ul class="nav nav-pills exam-nav flex-wrap gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('exams.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('exams.index')); ?>">
            <i class="fa fa-file-text-o me-2"></i>Examinations
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('assessment-types.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('assessment-types.index')); ?>">
            <i class="fa fa-tags me-2"></i>Assessment Types
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('grading-schemes.*') ? 'active' : ''); ?>"
           href="<?php echo e(route('grading-schemes.index')); ?>">
            <i class="fa fa-sliders me-2"></i>Grading Schemes
        </a>
    </li>
</ul>

<?php if (! $__env->hasRenderedOnce('064df724-b7f9-4837-bbb5-2bc5d39fe5ce')): $__env->markAsRenderedOnce('064df724-b7f9-4837-bbb5-2bc5d39fe5ce'); ?>
<style>
/* Examination Navigation Pills */
.exam-nav {
    --primary-color: #79c347;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-700: #374151;
    --border-radius: 8px;
}

.exam-nav .nav-link {
    background-color: var(--gray-100);
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    color: var(--gray-700);
    font-size: 14px;
    font-weight: 500;
    padding: 8px 16px;
    transition: all 0.2s;
}

.exam-nav .nav-link:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
    color: var(--gray-700);
}

.exam-nav .nav-link.active {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: #fff;
}

.exam-nav .nav-link:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.25);
}

@media (max-width: 768px) {
    .exam-nav .nav-link {
        padding: 6px 12px;
        font-size: 13px;
    }
}
</style>
<?php endif; ?>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/_nav.blade.php ENDPATH**/ ?>