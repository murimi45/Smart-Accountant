<div class="card filter-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Academic year</label>
                <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                    <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($year->id); ?>" <?php if((int) $yearId === (int) $year->id): echo 'selected'; endif; ?>>
                            <?php echo e($year->name); ?> <?php if($year->is_current): ?>(Active)<?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Term</label>
                <select name="term_id" class="form-select" onchange="this.form.submit()">
                    <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($term->id); ?>" <?php if((int) $termId === (int) $term->id): echo 'selected'; endif; ?>><?php echo e($term->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Learner</label>
                <div class="d-flex gap-2">
                    <input type="text" name="q" value="<?php echo e($q ?? ''); ?>" class="form-control" placeholder="Name or admission">
                    <button class="btn btn-light">Find</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/results/_filters.blade.php ENDPATH**/ ?>