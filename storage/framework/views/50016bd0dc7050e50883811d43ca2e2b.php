<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Assessment Types</h4>
                <p class="text-muted mb-0">Kinds of assessment your school runs, such as Opener, End Term or CBC Assessment</p>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fa fa-plus-circle me-2"></i>Add Assessment Type
            </h5>
        </div>
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route('assessment-types.store')); ?>" class="row g-3 align-items-end">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="status" value="active">
                <div class="col-md-5">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required
                           placeholder="e.g. End Term">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <?php $__currentLoopData = \App\Models\AssessmentType::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php if(old('category', 'exam') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100">
                        <i class="fa fa-plus me-2"></i>Add
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-tags me-2"></i>Assessment Type List
                </h5>
                <span class="badge bg-light text-dark"><?php echo e($types->count()); ?> Types</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Exams</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon"><?php echo e(strtoupper(substr($type->name, 0, 1))); ?></div>
                                        <div class="ms-3">
                                            <div class="grade-name"><?php echo e($type->name); ?></div>
                                            <?php if($type->description): ?>
                                                <div class="description-text"><?php echo e(\Illuminate\Support\Str::limit($type->description, 60)); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="year-text"><?php echo e($type->categoryLabel()); ?></span></td>
                                <td><span class="amount-text"><?php echo e($type->exams_count); ?></span></td>
                                <td>
                                    <?php if($type->isActive()): ?>
                                        <span class="badge badge-success"><i class="fa fa-check-circle me-1"></i>Active</span>
                                    <?php else: ?>
                                        <span class="badge-method">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo e(route('assessment-types.edit', $type)); ?>"
                                           class="btn btn-sm btn-light" title="Edit Assessment Type">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('assessment-types.destroy', $type)); ?>"
                                              onsubmit="return confirm('Delete this assessment type?');">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-danger" title="Delete Assessment Type">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No assessment types yet</p>
                                        <small class="d-block mb-3">
                                            Add your own above, or start with common ones (Opener, Midterm, End Term, CAT, Project, Practical, CBC Assessment). You can rename or remove them later.
                                        </small>
                                        <form method="POST" action="<?php echo e(route('assessment-types.defaults')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button class="btn btn-success">
                                                <i class="fa fa-magic me-2"></i>Add suggested types
                                            </button>
                                        </form>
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

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/assessment-types.blade.php ENDPATH**/ ?>