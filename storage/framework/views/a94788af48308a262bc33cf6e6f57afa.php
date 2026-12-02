<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Attendance settings</h4>
                <p class="text-muted mb-0">Sessions, school days, and how a late mark counts on the report card</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-light">Open register</a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card">
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('attendance-settings.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Sessions</label>
                        <textarea name="sessions_text" rows="4" class="form-control" required><?php echo e(old('sessions_text', implode("\n", $settings->sessions ?: []))); ?></textarea>
                        <div class="form-hint">One session per line. Morning is enough when the class is marked once a day.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Required school days</label>
                        <input type="number" name="required_days" class="form-control" min="1" max="200" value="<?php echo e(old('required_days', $settings->required_days)); ?>">
                        <div class="form-hint">Leave this empty and the report uses the sessions you have marked. With two sessions, each required day counts twice.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Late rule</label>
                        <select name="late_counts_as" class="form-select">
                            <?php $__currentLoopData = \App\Models\AttendanceSetting::LATE_RULES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(old('late_counts_as', $settings->late_counts_as) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-hint">Excused always counts as attended.</div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label">School days</label>
                    <div class="row g-2">
                        <?php $__currentLoopData = \App\Models\AttendanceSetting::DAYS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="school_days[]" value="<?php echo e($number); ?>" id="day-<?php echo e($number); ?>"
                                        <?php if(in_array($number, array_map('intval', old('school_days', $settings->school_days ?: [])), true)): echo 'checked'; endif; ?>>
                                    <label class="form-check-label" for="day-<?php echo e($number); ?>"><?php echo e($label); ?></label>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/attendance/settings.blade.php ENDPATH**/ ?>