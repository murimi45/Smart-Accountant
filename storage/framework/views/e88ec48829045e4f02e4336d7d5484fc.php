<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Class Teachers</h4>
                <p class="text-muted mb-0">Appoint one class teacher per class or stream for the academic year</p>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.subjects._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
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

    
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year->id); ?>" <?php if((int)$selectedYearId === (int)$year->id): echo 'selected'; endif; ?>>
                                <?php echo e($year->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-user-plus me-2"></i>Assign Class Teacher
            </h5>
        </div>
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('class-teachers.store')); ?>" class="row g-3 align-items-end">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="academic_year_id" value="<?php echo e($selectedYearId); ?>">
                <div class="col-md-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" id="ct_class_id" class="form-select" required>
                        <option value="">Select</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Stream</label>
                    <select name="stream_id" id="ct_stream_id" class="form-select">
                        <option value="">Whole class</option>
                        <?php $__currentLoopData = $streams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($stream->id); ?>" data-class="<?php echo e($stream->class_id); ?>">
                                <?php echo e($stream->class?->name); ?> <?php echo e($stream->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select" required>
                        <option value="">Select teacher</option>
                        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($teacher->id); ?>"><?php echo e($teacher->full_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100">
                        <i class="fa fa-save me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-user-tie me-2"></i>Current Class Teachers
                </h5>
                <span class="badge bg-light text-dark"><?php echo e(count($posts)); ?> Teachers</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Class / Stream</th>
                            <th>Class Teacher</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon">
                                            <?php echo e(strtoupper(substr($row->classStreamLabel(), 0, 1))); ?>

                                        </div>
                                        <div class="ms-3">
                                            <div class="grade-name"><?php echo e($row->classStreamLabel()); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="teacher-avatar">
                                            <?php echo e(strtoupper(substr($row->teacher?->full_name ?? '?', 0, 1))); ?>

                                        </div>
                                        <div class="ms-3">
                                            <div class="grade-name"><?php echo e($row->teacher?->full_name); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo e(route('class-teachers.edit', $row)); ?>"
                                           class="btn btn-sm btn-light" title="Edit Class Teacher">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('class-teachers.destroy', $row)); ?>"
                                              onsubmit="return confirm('Remove this class teacher?');">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-danger" title="Remove Class Teacher">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No class teachers assigned yet</p>
                                        <small class="d-block">Use the form above to assign one</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('ct_class_id')?.addEventListener('change', function () {
    const classId = this.value;
    document.querySelectorAll('#ct_stream_id option[data-class]').forEach(opt => {
        opt.hidden = classId && opt.dataset.class !== classId;
    });
    document.getElementById('ct_stream_id').value = '';
});
</script>

<style>
/* Base Variables */
:root {
    --primary-color: #36a9e2;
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

/* Cards */
.table-card,
.filter-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.filter-card .card-body,
.form-body {
    padding: 16px 20px;
}

/* Form Controls */
.filter-card .form-label,
.form-body .form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.filter-card .form-select,
.form-body .form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.filter-card .form-select:focus,
.form-body .form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.15);
}

/* Table */
.fee-table {
    font-size: 14px;
}

.fee-table thead {
    background-color: var(--gray-50);
    border-bottom: 2px solid var(--gray-200);
}

.fee-table thead th {
    font-weight: 600;
    color: var(--gray-700);
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.fee-table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid var(--gray-100);
}

.fee-table tbody tr:hover {
    background-color: var(--gray-50);
}

/* Icons / Avatars */
.grade-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background-color: var(--gray-100);
    color: var(--gray-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    flex-shrink: 0;
}

.teacher-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e8f5e0;
    color: #3d7a1f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    flex-shrink: 0;
}

.grade-name {
    font-weight: 500;
    color: var(--gray-900);
}

/* Badges */
.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
}

.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-buttons .btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #2a8cbd;
    border-color: #2a8cbd;
}

.btn-success {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.btn-success:hover {
    background-color: var(--success-dark);
    border-color: var(--success-dark);
}

.btn-danger {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}

.btn-danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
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

/* Empty State */
.empty-state {
    color: var(--gray-400);
}

.empty-state i {
    opacity: 0.3;
}

.empty-state p {
    font-size: 16px;
    font-weight: 500;
    color: var(--gray-600);
}

.empty-state small {
    color: var(--gray-500);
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
    .grade-icon,
    .teacher-avatar {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .action-buttons .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }

    .fee-table {
        font-size: 13px;
    }

    .fee-table thead th,
    .fee-table tbody td {
        padding: 10px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/subjects/class-teachers.blade.php ENDPATH**/ ?>