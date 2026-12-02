<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Report card settings</h4>
                <p class="text-muted mb-0">Layout, signatures and whether fees can stop a report being published or downloaded</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('report-settings.preview')); ?>" class="btn btn-light">Preview</a>
                <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-light">Open report cards</a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card">
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('report-settings.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Presentation</label>
                        <select name="presentation" class="form-select">
                            <?php $__currentLoopData = \App\Models\ReportCardSetting::PRESENTATIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(old('presentation', $settings->presentation) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fee clearance</label>
                        <select name="fee_policy" class="form-select">
                            <?php $__currentLoopData = \App\Models\ReportCardSetting::FEE_POLICIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(old('fee_policy', $settings->fee_policy) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-hint">Reads the learner's invoice balance for the term. Nothing is hardcoded.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Motto</label>
                        <input type="text" name="motto" class="form-control" maxlength="180" value="<?php echo e(old('motto', $settings->motto)); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Headteacher name</label>
                        <input type="text" name="headteacher_name" class="form-control" maxlength="120" value="<?php echo e(old('headteacher_name', $settings->headteacher_name)); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Class teacher signature label</label>
                        <input type="text" name="class_teacher_label" class="form-control" required maxlength="60" value="<?php echo e(old('class_teacher_label', $settings->class_teacher_label)); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Headteacher signature label</label>
                        <input type="text" name="headteacher_label" class="form-control" required maxlength="60" value="<?php echo e(old('headteacher_label', $settings->headteacher_label)); ?>">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <?php $__currentLoopData = ['show_scores' => 'Scores', 'show_grades' => 'Grades or levels', 'show_positions' => 'Positions', 'show_comments' => 'Comments', 'show_attendance' => 'Attendance', 'show_fees' => 'Fee balance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="<?php echo e($name); ?>" value="1" id="<?php echo e($name); ?>" <?php if(old($name, $settings->{$name})): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="<?php echo e($name); ?>"><?php echo e($label); ?></label>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="form-actions mt-4">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/reports/settings.blade.php ENDPATH**/ ?>