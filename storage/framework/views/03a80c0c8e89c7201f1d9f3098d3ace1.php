<?php echo $__env->make('layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            <div class="sidebar_blog_1">
                <div class="sidebar_user_info">
                    <div class="user_profle_side">
                        <div class="user_img">
                            <img class="img-responsive" src="<?php echo e(asset('images/layout_img/user_img.jpg')); ?>" alt="User" />
                        </div>
                        <div class="user_info">
                            <h6><?php echo e(auth()->user()->school->school_name); ?></h6>
                            <p><span class="online_animation"></span> Teachers Portal</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar_blog_2">
                <h4>Teaching</h4>
                <ul class="list-unstyled components">
                    <li>
                        <a href="<?php echo e(route('teacher.dashboard')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.dashboard') ? 'active' : ''); ?>">
                            <i class="fa fa-tachometer blue_color"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('teacher.my-classes')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.my-classes') ? 'active' : ''); ?>">
                            <i class="fa fa-chalkboard-teacher purple_color"></i>
                            <span>My Classes & Subjects</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('teacher.exams')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.exams') ? 'active' : ''); ?>">
                            <i class="fa fa-file-text-o orange_color"></i>
                            <span>Exams</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('teacher.marks.index')); ?>"
                           class="<?php echo e(request()->routeIs('teacher.marks.*') ? 'active' : ''); ?>">
                            <i class="fa fa-pencil blue_color"></i>
                            <span>Marks</span>
                        </a>
                    </li>

                    <li>
                        <form id="logout-form" action="<?php echo e(route('logout.and.login')); ?>" method="POST" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-link text-start" style="color: #fff; text-decoration: none; padding-left: 20px;">
                                <i class="fa fa-sign-out red_color"></i>
                                <span>Logout & Login</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="content">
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