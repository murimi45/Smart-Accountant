<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Subjects & Class Allocation</h4>
                <p class="text-muted mb-0">Configure CBC learning areas, class offerings and teacher responsibilities</p>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.subjects._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fa fa-book"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Learning areas</div>
                            <div class="stat-value"><?php echo e($stats['subjects']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fa fa-sitemap"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Class allocations</div>
                            <div class="stat-value"><?php echo e($stats['allocations']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fa fa-chalkboard-teacher"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Teacher assignments</div>
                            <div class="stat-value"><?php echo e($stats['teacher_assignments']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fa fa-user-tie"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Class teachers</div>
                            <div class="stat-value"><?php echo e($stats['class_teachers']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon stat-icon-success">
                            <i class="fa fa-users"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Active teachers</div>
                            <div class="stat-value"><?php echo e($stats['teachers']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="year-notice mb-4">
        <i class="fa fa-calendar-alt me-2"></i>
        <strong>Active year:</strong> <?php echo e($currentYear?->name ?? 'Not set'); ?>

        <span class="year-note">— allocations and assignments are scoped to an academic year.</span>
    </div>

    
    <div class="row g-3">
        <div class="col-md-6 col-lg-3">
            <a href="<?php echo e(route('subjects.index')); ?>" class="card table-card step-link text-decoration-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-book"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="step-title mb-1">1. Learning Areas</h6>
                            <p class="step-text mb-0">Create CBC learning areas and set max marks</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?php echo e(route('class-subjects.index')); ?>" class="card table-card step-link text-decoration-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-sitemap"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="step-title mb-1">2. Class Allocation</h6>
                            <p class="step-text mb-0">Offer learning areas to classes and streams</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?php echo e(route('teacher-assignments.index')); ?>" class="card table-card step-link text-decoration-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-chalkboard-teacher"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="step-title mb-1">3. Teacher Assignments</h6>
                            <p class="step-text mb-0">Assign teachers to class learning areas</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?php echo e(route('class-teachers.index')); ?>" class="card table-card step-link text-decoration-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-user-tie"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="step-title mb-1">4. Class Teachers</h6>
                            <p class="step-text mb-0">Appoint class teachers per class/stream</p>
                        </div>
                    </div>
                </div>
            </a>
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

/* Stat Cards */
.stat-card .card-body {
    padding: 16px 20px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background-color: var(--gray-100);
    color: var(--gray-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.stat-icon-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.stat-label {
    font-size: 13px;
    color: var(--gray-500);
    font-weight: 500;
}

.stat-value {
    font-size: 24px;
    font-weight: 600;
    color: var(--gray-900);
    line-height: 1.2;
}

/* Active Year Notice */
.year-notice {
    background-color: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    padding: 12px 16px;
    font-size: 14px;
    color: var(--gray-700);
}

.year-note {
    color: var(--gray-500);
}

/* Setup Step Cards */
.step-link {
    transition: all 0.2s;
}

.step-link:hover {
    background-color: var(--gray-50);
    border-color: var(--gray-300);
}

.step-link:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.25);
}

.step-link .card-body {
    padding: 16px 20px;
}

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

.step-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--gray-900);
}

.step-text {
    font-size: 13px;
    color: var(--gray-500);
}

/* Responsive Design */
@media (max-width: 768px) {
    .stat-icon,
    .grade-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .stat-value {
        font-size: 20px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/subjects/hub.blade.php ENDPATH**/ ?>