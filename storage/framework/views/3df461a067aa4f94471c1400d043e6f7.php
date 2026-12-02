<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Welcome, <?php echo e(auth()->user()->displayName()); ?></h4>
                <p class="text-muted mb-0">Your CBC teaching and assessment overview</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('teacher.my-classes')); ?>" class="btn btn-success">
                    <i class="fa fa-chalkboard-teacher me-2"></i>My Classes &amp; Subjects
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

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="grade-icon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Current academic year</div>
                            <?php if($currentYear?->name): ?>
                                <div class="stat-value"><?php echo e($currentYear->name); ?></div>
                            <?php else: ?>
                                <div class="text-muted description-empty">
                                    <i class="fa fa-minus me-1"></i>Not set
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="grade-icon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Current term</div>
                            <?php if($currentTerm?->name): ?>
                                <div class="stat-value"><?php echo e($currentTerm->name); ?></div>
                            <?php else: ?>
                                <div class="text-muted description-empty">
                                    <i class="fa fa-minus me-1"></i>Not set
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="grade-icon">
                            <i class="fa fa-lock"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Portal access</div>
                            <div class="mt-1">
                                <?php if($teacher?->isActive()): ?>
                                    <span class="badge badge-success">
                                        <i class="fa fa-check-circle me-1"></i>Active
                                    </span>
                                <?php elseif($teacher): ?>
                                    <span class="badge-method">Inactive</span>
                                <?php else: ?>
                                    <span class="badge-method">Profile pending</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-rocket me-2"></i>Getting Started
            </h5>
        </div>
        <div class="card-body">
            <div class="empty-state text-center py-4">
                <i class="fa fa-inbox fa-3x mb-3"></i>
                <p class="mb-2">No class assignments yet</p>
                <small class="d-block mb-3">
                    Class and learning-area assignments will appear here once your school administrator
                    completes Subjects &amp; Class Allocation.
                </small>
                <a href="<?php echo e(route('teacher.my-classes')); ?>" class="btn btn-success">
                    <i class="fa fa-chalkboard-teacher me-2"></i>View My Classes &amp; Subjects
                </a>
            </div>
        </div>
    </div>
</div>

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

/* Stat cards */
.stat-card .card-body {
    padding: 20px;
}

.stat-label {
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-500);
    margin-bottom: 2px;
}

.stat-value {
    font-size: 18px;
    font-weight: 600;
    color: var(--gray-900);
}

/* Icon tile */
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

/* Text */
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
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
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
    .grade-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .stat-card .card-body {
        padding: 16px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.teacher', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/teacher/dashboard.blade.php ENDPATH**/ ?>