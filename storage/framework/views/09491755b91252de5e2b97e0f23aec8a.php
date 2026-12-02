<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Academic Setup</h4>
                <p class="text-muted mb-0">Configure academic years, terms, calendar, classes and streams for CBC</p>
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
        <div class="col-md-6 col-xl-3">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Active academic year</div>
                            <?php if($currentYear): ?>
                                <div class="stat-value"><?php echo e($currentYear->name); ?></div>
                                <div class="stat-sub">
                                    <?php echo e($currentYear->start_date?->format('d M Y')); ?> – <?php echo e($currentYear->end_date?->format('d M Y')); ?>

                                </div>
                            <?php else: ?>
                                <div class="text-muted description-empty">
                                    <i class="fa fa-minus me-1"></i>Not set
                                </div>
                                <div class="stat-sub">Activate a year to begin</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Active term</div>
                            <?php if($currentTerm): ?>
                                <div class="stat-value"><?php echo e($currentTerm->name); ?></div>
                                <div class="stat-sub">
                                    <?php if($currentTerm->end_date): ?>
                                        Ends <?php echo e(\Carbon\Carbon::parse($currentTerm->end_date)->format('d M Y')); ?>

                                    <?php else: ?>
                                        No end date set
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-muted description-empty">
                                    <i class="fa fa-minus me-1"></i>Not set
                                </div>
                                <div class="stat-sub">Set an active term</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-sitemap"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Structure</div>
                            <div class="stat-value"><?php echo e($classCount); ?> classes, <?php echo e($streamCount); ?> streams</div>
                            <div class="stat-sub"><?php echo e($yearCount); ?> years, <?php echo e($termCount); ?> terms</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card table-card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="grade-icon">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-label">Report deadline</div>
                            <?php if($calendar?->report_card_deadline): ?>
                                <div class="stat-value"><?php echo e($calendar->report_card_deadline->format('d M Y')); ?></div>
                            <?php else: ?>
                                <div class="text-muted description-empty">
                                    <i class="fa fa-minus me-1"></i>Not set
                                </div>
                            <?php endif; ?>
                            <div class="stat-sub">Current term calendar</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <?php if($upcomingDeadlines->isNotEmpty()): ?>
        <div class="card table-card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-bell me-2"></i>Upcoming Dates
                    </h5>
                    <span class="badge bg-light text-dark"><?php echo e($upcomingDeadlines->count()); ?> Upcoming</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th class="text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $upcomingDeadlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <span class="grade-name"><?php echo e($item['label']); ?></span>
                                    </td>
                                    <td class="text-end">
                                        <span class="term-badge">
                                            <?php echo e(\Carbon\Carbon::parse($item['date'])->format('d M Y')); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-cogs me-2"></i>Setup Sections
            </h5>
        </div>
        <div class="card-body setup-body">
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('academic-years.index')); ?>" class="setup-tile">
                        <div class="grade-icon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="setup-text">
                            <div class="grade-name">Academic Years</div>
                            <div class="stat-sub">Create, activate and close school years</div>
                        </div>
                        <i class="fa fa-angle-right setup-arrow"></i>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('termlist')); ?>" class="setup-tile">
                        <div class="grade-icon">
                            <i class="fa fa-list-ol"></i>
                        </div>
                        <div class="setup-text">
                            <div class="grade-name">Terms</div>
                            <div class="stat-sub">Manage term dates and the active term</div>
                        </div>
                        <i class="fa fa-angle-right setup-arrow"></i>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('academic.calendar.index')); ?>" class="setup-tile">
                        <div class="grade-icon">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>
                        <div class="setup-text">
                            <div class="grade-name">Academic Calendar</div>
                            <div class="stat-sub">Opening dates, exams and report deadlines</div>
                        </div>
                        <i class="fa fa-angle-right setup-arrow"></i>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('classlist')); ?>" class="setup-tile">
                        <div class="grade-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div class="setup-text">
                            <div class="grade-name">Class Levels</div>
                            <div class="stat-sub">Grade levels used for CBC placement</div>
                        </div>
                        <i class="fa fa-angle-right setup-arrow"></i>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('streams.index')); ?>" class="setup-tile">
                        <div class="grade-icon">
                            <i class="fa fa-sitemap"></i>
                        </div>
                        <div class="setup-text">
                            <div class="grade-name">Streams</div>
                            <div class="stat-sub">Streams within each class level</div>
                        </div>
                        <i class="fa fa-angle-right setup-arrow"></i>
                    </a>
                </div>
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
    font-size: 17px;
    font-weight: 600;
    color: var(--gray-900);
    line-height: 1.3;
}

.stat-sub {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 2px;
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

.grade-name {
    font-weight: 500;
    color: var(--gray-900);
}

/* Setup tiles */
.setup-body {
    padding: 20px;
}

.setup-tile {
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
    padding: 14px 16px;
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    text-decoration: none;
    transition: background-color 0.2s, border-color 0.2s;
}

.setup-tile:hover {
    background-color: var(--gray-50);
    border-color: var(--success-color);
}

.setup-tile:hover .grade-icon {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.setup-tile:focus-visible {
    outline: 2px solid var(--success-color);
    outline-offset: 2px;
}

.setup-text {
    flex: 1;
    min-width: 0;
}

.setup-arrow {
    color: var(--gray-400);
    font-size: 18px;
}

.setup-tile:hover .setup-arrow {
    color: var(--success-dark);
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
}

.fee-table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid var(--gray-100);
}

.fee-table tbody tr:hover {
    background-color: var(--gray-50);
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

.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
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

    .stat-card .card-body,
    .setup-body {
        padding: 16px;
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
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/setup.blade.php ENDPATH**/ ?>