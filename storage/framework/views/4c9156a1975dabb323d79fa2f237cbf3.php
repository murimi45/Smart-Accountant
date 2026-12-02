<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Attendance</h4>
                <p class="text-muted mb-0"><?php echo e($settings->late_counts_as === 'absent' ? 'Late counts as absent.' : 'Late counts as attended.'); ?> Excused counts as attended.</p>
            </div>
            <?php if($routes['settings']): ?>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="<?php echo e(route($routes['settings'])); ?>" class="btn btn-light">Settings</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year->id); ?>" <?php if((int) $yearId === (int) $year->id): echo 'selected'; endif; ?>><?php echo e($year->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $termOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($termOption->id); ?>" <?php if($term && (int) $term->id === (int) $termOption->id): echo 'selected'; endif; ?>><?php echo e($termOption->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Choose a class</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classOption->id); ?>" <?php if($class && (int) $class->id === (int) $classOption->id): echo 'selected'; endif; ?>><?php echo e($classOption->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($streams->isNotEmpty()): ?>
                    <div class="col-md-3">
                        <label class="form-label">Stream</label>
                        <select name="stream_id" class="form-select" onchange="this.form.submit()">
                            <?php $__currentLoopData = $streams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $streamOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($streamOption->id); ?>" <?php if((int) $streamId === (int) $streamOption->id): echo 'selected'; endif; ?>><?php echo e($streamOption->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="<?php echo e($date); ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Session</label>
                    <select name="session" class="form-select" onchange="this.form.submit()">
                        <?php $__currentLoopData = $settings->sessions ?: []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sessionOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sessionOption); ?>" <?php if($session === $sessionOption): echo 'selected'; endif; ?>><?php echo e($sessionOption); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <?php if($class && $term): ?>
        <form method="POST" action="<?php echo e(route($routes['store'])); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="term_id" value="<?php echo e($term->id); ?>">
            <input type="hidden" name="class_id" value="<?php echo e($class->id); ?>">
            <input type="hidden" name="stream_id" value="<?php echo e($streamId); ?>">
            <input type="hidden" name="register_date" value="<?php echo e($date); ?>">
            <input type="hidden" name="session" value="<?php echo e($session); ?>">

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th style="width: 220px;">Mark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $learners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php ($current = old('marks.'.$enrollment->student_id, $existing->get($enrollment->student_id)?->status ?? 'present')); ?>
                                <tr>
                                    <td>
                                        <div class="grade-name"><?php echo e($enrollment->student?->full_name); ?></div>
                                        <div class="description-text"><?php echo e($enrollment->student?->admission); ?></div>
                                    </td>
                                    <td>
                                        <select name="marks[<?php echo e($enrollment->student_id); ?>]" class="form-select">
                                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($value); ?>" <?php if($current === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="2" class="text-center py-4 empty-state">No learners are enrolled in this class for the term.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($learners->isNotEmpty()): ?>
                    <div class="card-body">
                        <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save register</button>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/attendance/register.blade.php ENDPATH**/ ?>