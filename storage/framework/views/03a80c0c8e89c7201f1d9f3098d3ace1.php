<?php echo $__env->make('layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            <?php echo $__env->make('layouts.partials.sidebar.brand', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="sidebar_blog_2">
                <h4>Teaching</h4>
                <ul class="list-unstyled components">
                    <li>
                        <a href="<?php echo e(route('teacher.dashboard')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.dashboard') ? 'active' : ''); ?>">
                            <i class="fa-solid fa-gauge"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('teacher.my-classes')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.my-classes') ? 'active' : ''); ?>">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            <span>My classes</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('teacher.marks.index')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.marks.*') ? 'active' : ''); ?>">
                            <i class="fa-solid fa-pencil"></i>
                            <span>Marks</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('teacher.attendance.index')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.attendance.*') ? 'active' : ''); ?>">
                            <i class="fa-regular fa-square-check"></i>
                            <span>Attendance</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('teacher.reports.index')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.reports.*') ? 'active' : ''); ?>">
                            <i class="fa-regular fa-file-lines"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="content">
            <?php echo $__env->make('layouts.partials.topbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="midde_cont">
                <?php echo $__env->yieldContent('main'); ?>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/dashboard.js"></script>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/teacher.blade.php ENDPATH**/ ?>