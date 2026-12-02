<?php $__env->startSection('main'); ?>

<?php
    $backUrl = route('class-subjects.index', [
        'academic_year_id' => $classSubject->academic_year_id,
        'class_id' => $classSubject->class_id,
    ]);
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Edit Class Allocation</h4>
                <p class="text-muted mb-0">Update CBC learning area allocation for a class or stream</p>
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
                <i class="fa fa-sitemap me-2"></i>Allocation Details
            </h5>
        </div>

        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('class-subjects.update', $classSubject)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="form-section">
                    <div class="section-title">Class and stream</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Academic year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year->id); ?>" <?php if(old('academic_year_id', $classSubject->academic_year_id) == $year->id): echo 'selected'; endif; ?>>
                                        <?php echo e($year->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="edit_class_id" class="form-select" required>
                                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($class->id); ?>" <?php if(old('class_id', $classSubject->class_id) == $class->id): echo 'selected'; endif; ?>>
                                        <?php echo e($class->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stream</label>
                            <select name="stream_id" id="edit_stream_id" class="form-select">
                                <option value="">All streams</option>
                                <?php $__currentLoopData = $streams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($stream->id); ?>"
                                            data-class="<?php echo e($stream->class_id); ?>"
                                            <?php if(old('stream_id', $classSubject->stream_id) == $stream->id): echo 'selected'; endif; ?>>
                                        <?php echo e($stream->class?->name); ?> <?php echo e($stream->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <div class="section-title">Learning area</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Learning area <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select" required>
                                <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($subject->id); ?>" <?php if(old('subject_id', $classSubject->subject_id) == $subject->id): echo 'selected'; endif; ?>>
                                        <?php echo e($subject->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Max marks override</label>
                            <input type="number" step="0.01" min="1" name="max_marks" class="form-control"
                                   value="<?php echo e(old('max_marks', $classSubject->max_marks)); ?>" placeholder="Optional">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_compulsory" value="1" id="edit_compulsory"
                                       <?php if(old('is_compulsory', $classSubject->is_compulsory)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="edit_compulsory">Compulsory learning area</label>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="form-actions">
                    <button class="btn btn-success">
                        <i class="fa fa-save me-2"></i>Update Allocation
                    </button>
                    <a href="<?php echo e($backUrl); ?>" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const classSelect = document.getElementById('edit_class_id');
    const streamSelect = document.getElementById('edit_stream_id');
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/subjects/allocation-edit.blade.php ENDPATH**/ ?>