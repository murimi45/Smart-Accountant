<?php $__env->startSection('main'); ?>

<?php
    $editing   = isset($teacher);
    $hasPortal = $editing && $teacher->user_id;
    $portalOn  = $hasPortal || old('create_portal_access');
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1"><?php echo e($editing ? 'Edit Teacher' : 'Add Teacher'); ?></h4>
                <p class="text-muted mb-0">
                    <?php echo e($editing ? 'Update teacher profile and portal access' : 'Register a teacher for CBC academic operations'); ?>

                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('teachers.index')); ?>" class="btn btn-light">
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

    <form method="POST"
          action="<?php echo e($editing ? route('teachers.update', $teacher) : route('teachers.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($editing): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-user me-2"></i>Teacher Profile
                    </h5>
                    <?php if($editing): ?>
                        <span class="badge bg-light text-dark">ID #<?php echo e($teacher->id); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="full_name" class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" id="full_name" name="full_name"
                               class="form-control <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('full_name', $teacher->full_name ?? '')); ?>" required>
                        <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label for="tsc_number" class="form-label">TSC number</label>
                        <input type="text" id="tsc_number" name="tsc_number"
                               class="form-control <?php $__errorArgs = ['tsc_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('tsc_number', $teacher->tsc_number ?? '')); ?>">
                        <?php $__errorArgs = ['tsc_number'];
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
                               value="<?php echo e(old('phone', $teacher->phone ?? '')); ?>">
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
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('email', $teacher->email ?? '')); ?>">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php else: ?>
                            <div class="form-hint">Required if portal login is enabled.</div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status"
                                class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="active" <?php if(old('status', $teacher->status ?? 'active') === 'active'): echo 'selected'; endif; ?>>Active</option>
                            <option value="inactive" <?php if(old('status', $teacher->status ?? '') === 'inactive'): echo 'selected'; endif; ?>>Inactive</option>
                        </select>
                        <?php $__errorArgs = ['status'];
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
                <h5 class="mb-0">
                    <i class="fa fa-key me-2"></i>Permissions
                </h5>
            </div>
            <div class="card-body form-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="permission-tile">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="is_headteacher" value="1"
                                       id="is_headteacher"
                                       <?php if(old('is_headteacher', $teacher->is_headteacher ?? false)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="is_headteacher">Headteacher</label>
                            </div>
                            <small class="form-hint d-block mt-1">Full oversight of academic operations.</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="permission-tile">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="can_moderate" value="1"
                                       id="can_moderate"
                                       <?php if(old('can_moderate', $teacher->can_moderate ?? false)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="can_moderate">Can moderate results</label>
                            </div>
                            <small class="form-hint d-block mt-1">Review and approve submitted marks.</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="permission-tile">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="can_publish_reports" value="1"
                                       id="can_publish_reports"
                                       <?php if(old('can_publish_reports', $teacher->can_publish_reports ?? false)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="can_publish_reports">Can publish report cards</label>
                            </div>
                            <small class="form-hint d-block mt-1">Release report cards to parents.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-lock me-2"></i>Teachers Portal Login
                    </h5>
                    <?php if($hasPortal): ?>
                        <span class="badge badge-success">
                            <i class="fa fa-check-circle me-1"></i>Portal enabled
                        </span>
                    <?php else: ?>
                        <span class="badge-method">No portal access</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body form-body">
                <?php if($hasPortal): ?>
                    <p class="text-muted mb-3">
                        This teacher already has portal access. Leave the password blank to keep the current one.
                    </p>
                    <input type="hidden" name="create_portal_access" value="1">
                <?php else: ?>
                    <div class="permission-tile mb-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="create_portal_access" value="1"
                                   id="create_portal_access" <?php if(old('create_portal_access')): echo 'checked'; endif; ?>>
                            <label class="form-check-label" for="create_portal_access">
                                Create Teachers Portal login for this teacher
                            </label>
                        </div>
                        <small class="form-hint d-block mt-1">
                            The teacher signs in with the email above and the password you set here.
                        </small>
                    </div>
                <?php endif; ?>

                <div id="portal-fields" class="row g-3 <?php echo e($portalOn ? '' : 'portal-disabled'); ?>">
                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Password <?php echo e($hasPortal ? '(optional)' : ''); ?>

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
                               <?php echo e($portalOn ? '' : 'disabled'); ?>>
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
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               autocomplete="new-password" class="form-control"
                               <?php echo e($portalOn ? '' : 'disabled'); ?>>
                    </div>
                </div>
            </div>

            <div class="card-footer form-footer">
                <a href="<?php echo e(route('teachers.index')); ?>" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i><?php echo e($editing ? 'Update Teacher' : 'Register Teacher'); ?>

                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Base Variables */
:root {
    --primary-color: #79c347;
    --success-color: #79c347;
    --success-dark: #5fa732;
    --danger-color: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-900: #111827;
    --border-radius: 8px;
}

/* Page Header */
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

/* Card */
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

/* Form body / footer */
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

/* Form controls */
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
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
}

.form-control:disabled {
    background-color: var(--gray-100);
    cursor: not-allowed;
}

.form-control.is-invalid,
.form-select.is-invalid {
    border-color: var(--danger-color);
}

.form-control.is-invalid:focus,
.form-select.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

.invalid-feedback {
    font-size: 12px;
}

.form-hint {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 4px;
}

/* Checkboxes */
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

/* Permission tile */
.permission-tile {
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    padding: 14px 16px;
    height: 100%;
}

.permission-tile:hover {
    border-color: var(--gray-300);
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

/* Portal fields disabled state */
.portal-disabled {
    opacity: 0.55;
}

/* Badges */
.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
}

.badge-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.badge-method {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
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

/* Alerts */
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

/* Responsive Design */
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('create_portal_access');
    const fields = document.getElementById('portal-fields');
    if (!toggle || !fields) return;

    const inputs = fields.querySelectorAll('input');

    function sync() {
        const on = toggle.checked;
        fields.classList.toggle('portal-disabled', !on);
        inputs.forEach(function (input) { input.disabled = !on; });
    }

    toggle.addEventListener('change', sync);
    sync();
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/teachers/create.blade.php ENDPATH**/ ?>