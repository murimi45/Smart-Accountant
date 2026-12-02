<?php $__env->startSection('main'); ?>

<div class="main-wrapper app-form">
    <div class="page-header mb-4">
        <h4 class="mb-1">Account</h4>
        <p class="text-muted mb-0">Your sign-in details</p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card table-card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted">Name</div>
                    <div><?php echo e($user->displayName()); ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Email</div>
                    <div><?php echo e($user->email); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">Change password</h5></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('account.password')); ?>" class="row g-3">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="col-md-4">
                    <label class="form-label" for="current_password">Current password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
                    <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="password">New password</label>
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
                    <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
                <div class="col-12">
                    <button class="btn btn-success">Update password</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php echo $__env->make('layouts.partials.app-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/account/edit.blade.php ENDPATH**/ ?>