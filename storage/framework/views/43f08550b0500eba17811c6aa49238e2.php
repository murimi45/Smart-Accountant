<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h4 class="mb-1">Academic Calendar</h4>
                <p class="text-muted mb-0">Term opening dates, exam windows and report deadlines</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('academic.setup')); ?>" class="btn btn-light">
                        <i class="fa fa-arrow-left me-2"></i>Academic Setup
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('termlist')); ?>" class="btn btn-light">
                        <i class="fa fa-arrow-left me-2"></i>Terms
                    </a>
                <?php endif; ?>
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

    
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('academic.calendar.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                        <?php $__empty_1 = true; $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <option value="<?php echo e($year->id); ?>" <?php if((int) $selectedYearId === (int) $year->id): echo 'selected'; endif; ?>>
                                <?php echo e($year->name); ?>

                                <?php if($year->is_current): ?> (Active) <?php endif; ?>
                                <?php if($year->status === 'closed'): ?> (Closed) <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <option value="">No academic years yet</option>
                        <?php endif; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-calendar-alt me-2"></i>Term Calendars
                </h5>
                <span class="badge bg-light text-dark"><?php echo e(count($terms)); ?> Terms</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Term</th>
                            <th>Opening</th>
                            <th>Closing</th>
                            <th>Midterm</th>
                            <th>End-term</th>
                            <th>Report Deadline</th>
                            <th>Next Opening</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $cal = $calendars->get($term->id) ?? $term->calendar; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon">
                                            <?php echo e(strtoupper(substr($term->name, 0, 1))); ?>

                                        </div>
                                        <div class="ms-3">
                                            <div class="grade-name"><?php echo e($term->name); ?></div>
                                            <?php if($term->active): ?>
                                                <span class="badge badge-success mt-1">
                                                    <i class="fa fa-check-circle me-1"></i>Active
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="date-text"><?php echo e($cal?->opening_date?->format('d M Y') ?? '—'); ?></span>
                                </td>
                                <td>
                                    <span class="date-text"><?php echo e($cal?->closing_date?->format('d M Y') ?? '—'); ?></span>
                                </td>
                                <td>
                                    <?php if($cal?->midterm_start): ?>
                                        <span class="term-badge">
                                            <?php echo e($cal->midterm_start->format('d M')); ?>

                                            <?php if($cal->midterm_end): ?> – <?php echo e($cal->midterm_end->format('d M')); ?> <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($cal?->endterm_start): ?>
                                        <span class="term-badge">
                                            <?php echo e($cal->endterm_start->format('d M')); ?>

                                            <?php if($cal->endterm_end): ?> – <?php echo e($cal->endterm_end->format('d M')); ?> <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="date-text"><?php echo e($cal?->report_card_deadline?->format('d M Y') ?? '—'); ?></span>
                                </td>
                                <td>
                                    <span class="date-text"><?php echo e($cal?->next_term_opening_date?->format('d M Y') ?? '—'); ?></span>
                                </td>
                                <td>
                                    <?php if (! ($term->belongsToClosedYear())): ?>
                                        <div class="action-buttons">
                                            <a href="<?php echo e(route('academic.calendar.edit', $term)); ?>"
                                               class="btn btn-sm btn-light"
                                               title="Edit Calendar">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge-method">Closed year</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No terms found</p>
                                        <small class="d-block mb-3">No terms exist for this academic year yet</small>
                                        <a href="<?php echo e(route('addterm')); ?>" class="btn btn-success">
                                            <i class="fa fa-plus me-2"></i>Add Term
                                        </a>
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

.filter-card .card-body {
    padding: 16px 20px;
}

/* Form Controls */
.filter-card .form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.filter-card .form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.filter-card .form-select:focus {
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

/* Term Icon */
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

/* Dates */
.date-text {
    color: var(--gray-700);
    font-weight: 500;
    font-size: 13px;
    white-space: nowrap;
}

/* Date Range Pill */
.term-badge {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
    white-space: nowrap;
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
    background-color: #5fa732;
    border-color: #5fa732;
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
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/calendar/index.blade.php ENDPATH**/ ?>