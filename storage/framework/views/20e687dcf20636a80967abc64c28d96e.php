<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Calendar — <?php echo e($term->name); ?></h4>
                <p class="text-muted mb-0"><?php echo e($term->academicYear?->name); ?> · Key CBC academic dates</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('academic.calendar.index', ['academic_year_id' => $term->academic_year_id])); ?>"
                   class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-4" role="alert">
            <div class="d-flex">
                <i class="fa fa-exclamation-circle me-2 mt-1"></i>
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-calendar-alt me-2"></i>Term Dates
            </h5>
        </div>

        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('academic.calendar.update', $term)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="form-section">
                    <div class="section-title">School dates</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">School opening date</label>
                            <input type="date" name="opening_date" class="form-control"
                                   value="<?php echo e(old('opening_date', optional($calendar->opening_date)->format('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">School closing date</label>
                            <input type="date" name="closing_date" class="form-control"
                                   value="<?php echo e(old('closing_date', optional($calendar->closing_date)->format('Y-m-d'))); ?>">
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Midterm exams</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Midterm exams start</label>
                            <input type="date" name="midterm_start" class="form-control"
                                   value="<?php echo e(old('midterm_start', optional($calendar->midterm_start)->format('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Midterm exams end</label>
                            <input type="date" name="midterm_end" class="form-control"
                                   value="<?php echo e(old('midterm_end', optional($calendar->midterm_end)->format('Y-m-d'))); ?>">
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">End-term exams</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">End-term exams start</label>
                            <input type="date" name="endterm_start" class="form-control"
                                   value="<?php echo e(old('endterm_start', optional($calendar->endterm_start)->format('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End-term exams end</label>
                            <input type="date" name="endterm_end" class="form-control"
                                   value="<?php echo e(old('endterm_end', optional($calendar->endterm_end)->format('Y-m-d'))); ?>">
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Reporting</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Report card deadline</label>
                            <input type="date" name="report_card_deadline" class="form-control"
                                   value="<?php echo e(old('report_card_deadline', optional($calendar->report_card_deadline)->format('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Next term opening date</label>
                            <input type="date" name="next_term_opening_date" class="form-control"
                                   value="<?php echo e(old('next_term_opening_date', optional($calendar->next_term_opening_date)->format('Y-m-d'))); ?>">
                            <small class="form-hint">Shown on learner report cards later.</small>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Notes</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3" class="form-control"
                                      placeholder="Optional school notes for this term"><?php echo e(old('notes', $calendar->notes)); ?></textarea>
                        </div>
                    </div>
                </div>

                
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Save calendar
                    </button>
                    <a href="<?php echo e(route('academic.calendar.index', ['academic_year_id' => $term->academic_year_id])); ?>"
                       class="btn btn-light">Cancel</a>
                </div>
            </form>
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

.form-body {
    padding: 24px 20px;
}

/* Form Sections */
.form-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--gray-100);
}

.section-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 12px;
}

/* Form Controls */
.form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.form-control {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.15);
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-hint {
    display: block;
    margin-top: 4px;
    font-size: 12px;
    color: var(--gray-500);
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 8px;
    align-items: center;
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

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-body {
        padding: 16px;
    }

    .form-actions .btn {
        flex: 1;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/calendar/edit.blade.php ENDPATH**/ ?>