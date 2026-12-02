<?php $__env->startSection('main'); ?>

<?php
    $backUrl = route('teacher-assignments.index', ['academic_year_id' => $teacherAssignment->academic_year_id]);
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Edit Teacher Assignment</h4>
                <p class="text-muted mb-0">Update the teacher, class, stream or learning area</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e($backUrl); ?>" class="btn btn-light">
                    <i class="fa fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.subjects._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-4" role="alert">
            <div class="d-flex">
                <i class="fa fa-exclamation-circle me-2 mt-1"></i>
                <ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-chalkboard-teacher me-2"></i>Assignment Details
            </h5>
        </div>

        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('teacher-assignments.update', $teacherAssignment)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="form-section">
                    <div class="section-title">Teacher and period</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Teacher <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select" required>
                                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($teacher->id); ?>" <?php if(old('teacher_id', $teacherAssignment->teacher_id) == $teacher->id): echo 'selected'; endif; ?>>
                                        <?php echo e($teacher->full_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year->id); ?>" <?php if(old('academic_year_id', $teacherAssignment->academic_year_id) == $year->id): echo 'selected'; endif; ?>>
                                        <?php echo e($year->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Term (optional)</label>
                            <select name="term_id" class="form-select">
                                <option value="">Whole year</option>
                                <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($term->id); ?>" <?php if(old('term_id', $teacherAssignment->term_id) == $term->id): echo 'selected'; endif; ?>>
                                        <?php echo e($term->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Class and learning area</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="edit_ta_class_id" class="form-select" required>
                                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($class->id); ?>" <?php if(old('class_id', $teacherAssignment->class_id) == $class->id): echo 'selected'; endif; ?>>
                                        <?php echo e($class->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stream</label>
                            <select name="stream_id" id="edit_ta_stream_id" class="form-select">
                                <option value="">All streams</option>
                                <?php $__currentLoopData = $streams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($stream->id); ?>"
                                            data-class="<?php echo e($stream->class_id); ?>"
                                            <?php if(old('stream_id', $teacherAssignment->stream_id) == $stream->id): echo 'selected'; endif; ?>>
                                        <?php echo e($stream->class?->name); ?> <?php echo e($stream->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Learning area <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($subject->id); ?>" <?php if(old('subject_id', $teacherAssignment->subject_id) == $subject->id): echo 'selected'; endif; ?>>
                                        <?php echo e($subject->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">The learning area must already be allocated to the class.</small>
                </div>

                
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Update Assignment
                    </button>
                    <a href="<?php echo e($backUrl); ?>" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const classSelect = document.getElementById('edit_ta_class_id');
    const streamSelect = document.getElementById('edit_ta_stream_id');
    function filterStreams() {
        const classId = classSelect.value;
        streamSelect.querySelectorAll('option[data-class]').forEach(opt => {
            opt.hidden = classId && opt.dataset.class !== classId;
        });
    }
    classSelect?.addEventListener('change', () => { streamSelect.value = ''; filterStreams(); });
    filterStreams();
})();
</script>

<?php echo $__env->make('academic.subjects._edit-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/subjects/teacher-assignment-edit.blade.php ENDPATH**/ ?>