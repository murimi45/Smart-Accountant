<?php $__env->startSection('main'); ?>

<?php
    $editing = isset($admin);
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1"><?php echo e($editing ? 'Edit Admin' : 'Add Admin'); ?></h4>
                <p class="text-muted mb-0">
                    <?php echo e($editing ? 'Update this user\'s account and exam authority' : 'Create an admin or accountant account'); ?>

                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('admins.index')); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex">
                <i class="fa fa-exclamation-circle me-2 mt-1"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="<?php echo e($editing ? route('admins.update', $admin->id) : route('admins.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php if($editing): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-user me-2"></i>Account</h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="admin_name" class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" id="admin_name" name="admin_name"
                               class="form-control <?php $__errorArgs = ['admin_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('admin_name', $admin->admin_name ?? '')); ?>" required>
                        <?php $__errorArgs = ['admin_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email"
                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('email', $admin->email ?? '')); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" id="phone" name="phone"
                               class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('phone', $admin->phone ?? '')); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="admin" <?php if(old('role', $admin->role ?? 'admin') == 'admin'): echo 'selected'; endif; ?>>Admin</option>
                            <option value="Accountant" <?php if(old('role', $admin->role ?? '') == 'Accountant'): echo 'selected'; endif; ?>>Accountant</option>
                        </select>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-key me-2"></i>Exam authority</h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="permission-tile">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="is_headteacher" value="1"
                                       id="admin_is_headteacher"
                                       <?php if(old('is_headteacher', $admin->is_headteacher ?? false)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="admin_is_headteacher">Headteacher</label>
                            </div>
                            <small class="form-hint d-block mt-1">Can publish results, reopen an exam, and change the marks window.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="permission-tile">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="can_publish_reports" value="1"
                                       id="admin_can_publish"
                                       <?php if(old('can_publish_reports', $admin->can_publish_reports ?? false)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="admin_can_publish">Can publish results</label>
                            </div>
                            <small class="form-hint d-block mt-1">Same exam actions, without being the headteacher.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-lock me-2"></i>Sign-in</h5>
            </div>
            <div class="card-body form-body">
                <?php if($editing): ?>
                    <p class="form-hint mb-3">Leave the password blank to keep the current one.</p>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Password <?php if (! ($editing)): ?><span class="text-danger">*</span><?php endif; ?>
                        </label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               <?php echo e($editing ? '' : 'required'); ?>>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">
                            Confirm password <?php if (! ($editing)): ?><span class="text-danger">*</span><?php endif; ?>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               autocomplete="new-password" class="form-control"
                               <?php echo e($editing ? '' : 'required'); ?>>
                    </div>
                </div>
            </div>
            <div class="card-footer form-footer">
                <a href="<?php echo e(route('admins.index')); ?>" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i><?php echo e($editing ? 'Update Admin' : 'Create Admin'); ?>

                </button>
            </div>
        </div>
    </form>
</div>

<style>
:root {
    --success-color: #79c347;
    --success-dark: #5fa732;
    --danger-color: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-500: #6b7280;
    --gray-700: #374151;
    --gray-900: #111827;
    --border-radius: 8px;
}

.page-header h4 {
    font-size: 24px;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0;
}

.page-header p {
    font-size: 14px;
    color: var(--gray-500);
}

.table-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.table-card .card-header h5 {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-900);
}

.form-body {
    padding: 20px;
}

.form-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 16px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

.form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.form-control,
.form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    padding: 9px 12px;
    font-size: 14px;
    color: var(--gray-900);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
}

.form-control.is-invalid,
.form-select.is-invalid {
    border-color: var(--danger-color);
}

.invalid-feedback {
    font-size: 12px;
}

.form-hint {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 4px;
}

.form-check-input {
    border-color: var(--gray-300);
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.form-check-input:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
}

.form-check-label {
    font-size: 14px;
    font-weight: 500;
    color: var(--gray-900);
    cursor: pointer;
}

.permission-tile {
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    padding: 14px 16px;
    height: 100%;
}

.permission-tile .form-check {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-left: 0;
}

.permission-tile .form-check-input {
    float: none;
    margin: 0;
    flex-shrink: 0;
}

.permission-tile .form-hint {
    padding-left: 26px;
}

.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
}

.btn-success {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.btn-success:hover {
    background-color: var(--success-dark);
    border-color: var(--success-dark);
}

.btn-light {
    background-color: var(--gray-100);
    border-color: var(--gray-200);
    color: var(--gray-700);
}

.btn-light:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
}

.alert {
    border-radius: var(--border-radius);
    border: none;
    padding: 12px 16px;
}

.alert-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

@media (max-width: 768px) {
    .form-body,
    .form-footer {
        padding: 16px;
    }

    .form-footer {
        flex-direction: column-reverse;
    }

    .form-footer .btn {
        width: 100%;
    }
}
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/admins/create.blade.php ENDPATH**/ ?>