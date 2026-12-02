<?php $__env->startSection('main'); ?>

<div class="main-wrapper users-page">
    <?php echo $__env->make('users._tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Teacher Management</h4>
                <p class="text-muted mb-0">Register teachers and manage Teachers Portal access</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('subjects.hub')); ?>" class="btn btn-light me-2">Subjects &amp; classes</a>
                <a href="<?php echo e(route('teachers.create')); ?>" class="btn btn-success">
                    <i class="fa fa-plus me-2"></i>Add Teacher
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

    
    <div class="card table-card mb-4">
        <div class="card-body filter-body">
            <form method="GET" action="<?php echo e(route('teachers.index')); ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" id="search" name="search" class="form-control"
                               placeholder="Name, TSC, email or phone"
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">All</option>
                            <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>Active</option>
                            <option value="inactive" <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-fill">
                                <i class="fa fa-search me-2"></i>Search
                            </button>
                            <a href="<?php echo e(route('teachers.index')); ?>" class="btn btn-light" title="Reset filters">
                                <i class="fa fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-users me-2"></i>Teachers
                </h5>
                <span class="badge bg-light text-dark"><?php echo e($teachers->total()); ?> Teachers</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>TSC No.</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Portal</th>
                            <th>Permissions</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="grade-icon">
                                        <?php echo e(strtoupper(substr($teacher->full_name, 0, 1))); ?>

                                    </div>
                                    <div class="ms-3">
                                        <div class="grade-name"><?php echo e($teacher->full_name); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if($teacher->tsc_number): ?>
                                    <span class="term-badge"><?php echo e($teacher->tsc_number); ?></span>
                                <?php else: ?>
                                    <span class="text-muted description-empty">
                                        <i class="fa fa-minus me-1"></i>Not set
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($teacher->phone): ?>
                                    <span class="description-text"><?php echo e($teacher->phone); ?></span>
                                <?php else: ?>
                                    <span class="text-muted description-empty">
                                        <i class="fa fa-minus me-1"></i>Not set
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($teacher->email): ?>
                                    <span class="description-text"><?php echo e($teacher->email); ?></span>
                                <?php else: ?>
                                    <span class="text-muted description-empty">
                                        <i class="fa fa-minus me-1"></i>Not set
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($teacher->user_id): ?>
                                    <span class="badge badge-success">
                                        <i class="fa fa-check-circle me-1"></i>Enabled
                                    </span>
                                <?php else: ?>
                                    <span class="badge-method">No login</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="permission-badges">
                                    <?php if($teacher->is_headteacher): ?>
                                        <span class="term-badge">Headteacher</span>
                                    <?php endif; ?>
                                    <?php if($teacher->can_moderate): ?>
                                        <span class="term-badge">Moderate</span>
                                    <?php endif; ?>
                                    <?php if($teacher->can_publish_reports): ?>
                                        <span class="term-badge">Publish</span>
                                    <?php endif; ?>
                                    <?php if(!$teacher->is_headteacher && !$teacher->can_moderate && !$teacher->can_publish_reports): ?>
                                        <span class="text-muted description-empty">
                                            <i class="fa fa-minus me-1"></i>None
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if(strtolower($teacher->status) == 'active'): ?>
                                    <span class="badge badge-success">
                                        <i class="fa fa-check-circle me-1"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge-method">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?php echo e(route('teachers.edit', $teacher)); ?>"
                                       class="btn btn-sm btn-light"
                                       title="Edit Teacher">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('teachers.destroy', $teacher)); ?>" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to remove this teacher?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Remove Teacher">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fa fa-inbox fa-3x mb-3"></i>
                                    <?php if(request()->hasAny(['search', 'status'])): ?>
                                        <p class="mb-2">No teachers match your filters</p>
                                        <small class="d-block mb-3">Try a different search or reset the filters</small>
                                        <a href="<?php echo e(route('teachers.index')); ?>" class="btn btn-light">
                                            <i class="fa fa-refresh me-2"></i>Reset Filters
                                        </a>
                                    <?php else: ?>
                                        <p class="mb-2">No teachers registered yet</p>
                                        <small class="d-block mb-3">Click "Add Teacher" to register one</small>
                                        <a href="<?php echo e(route('teachers.create')); ?>" class="btn btn-success">
                                            <i class="fa fa-plus me-2"></i>Add Teacher
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if($teachers->hasPages()): ?>
            <div class="card-footer pagination-footer">
                <?php echo e($teachers->withQueryString()->links()); ?>

            </div>
        <?php endif; ?>
    </div>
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

/* Filters */
.filter-body {
    padding: 20px;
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
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.18);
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

/* Avatar tile */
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

.grade-name {
    font-weight: 500;
    color: var(--gray-900);
}

/* Pills */
.term-badge {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

.permission-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}

/* Text */
.description-text {
    color: var(--gray-700);
    font-size: 13px;
}

.description-empty {
    font-size: 13px;
    font-style: italic;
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

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-buttons form {
    margin: 0;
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

/* Pagination */
.pagination-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 12px 20px;
}

.pagination-footer .pagination {
    margin: 0;
    justify-content: flex-end;
}

.pagination-footer .page-link {
    color: var(--gray-700);
    border-color: var(--gray-200);
    font-size: 13px;
}

.pagination-footer .page-item.active .page-link {
    background-color: var(--success-color);
    border-color: var(--success-color);
    color: #fff;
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
    .filter-body {
        padding: 16px;
    }

    .grade-icon {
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

    .pagination-footer .pagination {
        justify-content: center;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/teachers/index.blade.php ENDPATH**/ ?>