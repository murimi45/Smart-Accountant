<?php echo $__env->make('layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            <?php echo $__env->make('layouts.partials.sidebar.brand', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if(auth()->user()->hasRole('admin', 'superadmin')): ?>
                <?php echo $__env->make('layouts.partials.sidebar.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php elseif(auth()->user()->isAccountant()): ?>
                <?php echo $__env->make('layouts.partials.sidebar.accountant', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php elseif(auth()->user()->isHrManager()): ?>
                <?php echo $__env->make('layouts.partials.sidebar.hr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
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
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/app.blade.php ENDPATH**/ ?>