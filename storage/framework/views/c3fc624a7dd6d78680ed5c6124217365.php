<?php $__env->startSection('main'); ?>

<?php
    $editing = $exam !== null;
    $coreLocked = $editing && ! $exam->canEditCoreFields();
    $backUrl = $editing ? route('exams.show', $exam) : route('exams.index');
    $selectedYear = old('academic_year_id', $exam->academic_year_id ?? $currentYearId);
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1"><?php echo e($editing ? 'Edit Exam' : 'Create Exam'); ?></h4>
                <p class="text-muted mb-0">
                    <?php echo e($editing ? 'Update exam details' : 'A specific occurrence of an assessment type, for example End Term 2 Examination'); ?>

                </p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e($backUrl); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php if($types->isEmpty() && ! $editing): ?>
        <div class="notice notice-warning mb-4">
            <i class="fa fa-exclamation-triangle me-2"></i>
            You have no active assessment types yet.
            <a href="<?php echo e(route('assessment-types.index')); ?>">Add assessment types</a> before creating an exam.
        </div>
    <?php endif; ?>

    <?php if($coreLocked): ?>
        <div class="notice notice-info mb-4">
            <i class="fa fa-lock me-2"></i>
            Type, academic year, term and marks window are fixed once an exam leaves Draft.
            To change the marks window, use <strong>Change marks window</strong> on the exam page
            (authorised users only, with a recorded reason).
        </div>
    <?php endif; ?>

    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-file-text-o me-2"></i><?php echo e($editing ? 'Exam Details' : 'New Exam'); ?>

            </h5>
        </div>

        <div class="card-body form-body roomy">
            <form method="POST" action="<?php echo e($editing ? route('exams.update', $exam) : route('exams.store')); ?>">
                <?php echo csrf_field(); ?>
                <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

                
                <div class="form-section">
                    <div class="section-title">Basic details</div>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Exam name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                   value="<?php echo e(old('name', $exam->name ?? '')); ?>"
                                   placeholder="e.g. End Term 2 Examination 2026">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Assessment type <span class="text-danger">*</span></label>
                            <select name="assessment_type_id" class="form-select" required <?php if($coreLocked): echo 'disabled'; endif; ?>>
                                <option value="">Select type</option>
                                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->id); ?>" <?php if(old('assessment_type_id', $exam->assessment_type_id ?? '') == $type->id): echo 'selected'; endif; ?>>
                                        <?php echo e($type->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($coreLocked && $exam->assessmentType && $types->where('id', $exam->assessment_type_id)->isEmpty()): ?>
                                    <option value="<?php echo e($exam->assessment_type_id); ?>" selected><?php echo e($exam->assessmentType->name); ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Academic year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" id="exam_year" class="form-select" required <?php if($coreLocked): echo 'disabled'; endif; ?>>
                                <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year->id); ?>" <?php if((int) $selectedYear === (int) $year->id): echo 'selected'; endif; ?>><?php echo e($year->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($coreLocked && $years->where('id', $exam->academic_year_id)->isEmpty()): ?>
                                    <option value="<?php echo e($exam->academic_year_id); ?>" selected><?php echo e($exam->academicYear?->name); ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Term <span class="text-danger">*</span></label>
                            <select name="term_id" id="exam_term" class="form-select" required <?php if($coreLocked): echo 'disabled'; endif; ?>>
                                <option value="">Select term</option>
                                <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($term->id); ?>" data-year="<?php echo e($term->academic_year_id); ?>"
                                            <?php if(old('term_id', $exam->term_id ?? '') == $term->id): echo 'selected'; endif; ?>>
                                        <?php echo e($term->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Marks entry window</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Marks open</label>
                            <input type="date" name="marks_open_date" class="form-control" <?php if($coreLocked): echo 'disabled'; endif; ?>
                                   value="<?php echo e(old('marks_open_date', optional($exam?->marks_open_date)->toDateString())); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Marks close</label>
                            <input type="date" name="marks_close_date" class="form-control" <?php if($coreLocked): echo 'disabled'; endif; ?>
                                   value="<?php echo e(old('marks_close_date', optional($exam?->marks_close_date)->toDateString())); ?>">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-hint mb-2">
                                Teachers cannot enter or change marks outside these dates (both inclusive).
                                Both are required before the exam can be opened.
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Weighting (optional)</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Weight (%)</label>
                            <?php
                                $weightValue = old('weight', $exam?->weight);
                                $weightValue = ($weightValue === null || $weightValue === '') ? '' : (int) round((float) $weightValue);
                            ?>
                            <input type="number" step="1" min="0" max="100" inputmode="numeric" name="weight"
                                   class="form-control no-wheel"
                                   value="<?php echo e($weightValue); ?>" placeholder="Leave blank for none">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Grading scheme</label>
                            <select name="grading_scheme_id" class="form-select">
                                <option value="">School default</option>
                                <?php $__currentLoopData = $schemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scheme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($scheme->id); ?>" <?php if((string) old('grading_scheme_id', $exam?->grading_scheme_id ?? '') === (string) $scheme->id): echo 'selected'; endif; ?>>
                                        <?php echo e($scheme->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-hint mb-2">
                                Only set a weight if your school combines assessments into one term result.
                                Leave it blank to report this assessment on its own. Weights do not have to add up to 100%.
                                Leave the scheme blank to use the school default for this kind of assessment.
                            </div>
                        </div>
                    </div>
                </div>

                <?php if($editing): ?>
                    
                    <div class="form-section">
                        <div class="section-title">Description</div>
                        <textarea name="description" rows="3" class="form-control"
                                  placeholder="Optional notes for staff"><?php echo e(old('description', $exam->description ?? '')); ?></textarea>
                    </div>
                <?php endif; ?>

                
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i><?php echo e($editing ? 'Update Exam' : 'Create Exam'); ?>

                    </button>
                    <a href="<?php echo e($backUrl); ?>" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const year = document.getElementById('exam_year');
    const term = document.getElementById('exam_term');
    if (!year || !term) return;

    function filterTerms() {
        term.querySelectorAll('option[data-year]').forEach(opt => {
            opt.hidden = opt.dataset.year !== year.value;
        });
        const selected = term.options[term.selectedIndex];
        if (selected && selected.dataset.year && selected.dataset.year !== year.value) {
            term.value = '';
        }
    }
    year.addEventListener('change', filterTerms);
    filterTerms();
})();

document.querySelectorAll('input.no-wheel').forEach(function (input) {
    input.addEventListener('wheel', function (event) {
        event.preventDefault();
    }, { passive: false });
});
</script>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/form.blade.php ENDPATH**/ ?>