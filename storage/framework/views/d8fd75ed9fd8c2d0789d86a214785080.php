
<ul class="nav nav-pills exam-nav flex-wrap gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('results.index', 'results.class', 'results.subject', 'teacher.results.index', 'teacher.results.class', 'teacher.results.subject') ? 'active' : ''); ?>"
           href="<?php echo e(route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId])); ?>">
            <i class="fa fa-bar-chart me-2"></i>Analysis
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('results.missing', 'teacher.results.missing') ? 'active' : ''); ?>"
           href="<?php echo e(route($routes['missing'], ['academic_year_id' => $yearId, 'term_id' => $termId])); ?>">
            <i class="fa fa-user-times me-2"></i>Missing marks
        </a>
    </li>
    <?php if($routes['recalculate']): ?>
        <li class="nav-item">
            <a class="nav-link <?php echo e(request()->routeIs('grading-schemes.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('grading-schemes.index')); ?>">
                <i class="fa fa-sliders me-2"></i>Grading schemes
            </a>
        </li>
    <?php endif; ?>
</ul>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/_nav.blade.php ENDPATH**/ ?>