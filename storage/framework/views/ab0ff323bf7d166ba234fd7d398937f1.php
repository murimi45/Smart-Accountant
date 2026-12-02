<?php $__env->startSection('main'); ?>

<?php
    $statusBadge = fn ($s) => match ($s) {
        'open' => 'badge-success',
        'closed' => 'badge-warning',
        'published' => 'badge-info',
        default => 'badge-muted',
    };
?>

<div class="main-wrapper">
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Examination Configuration</h4>
                <p class="text-muted mb-0">Set up assessments, who sits them and when marks can be entered</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('exams.create')); ?>" class="btn btn-success">
                    <i class="fa fa-plus me-2"></i>Create Exam
                </a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year->id); ?>" <?php if((int)$selectedYearId === (int)$year->id): echo 'selected'; endif; ?>>
                                <?php echo e($year->name); ?> <?php if($year->is_current): ?>(Active)<?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All terms</option>
                        <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($term->id); ?>" <?php if((string)request('term_id') === (string)$term->id): echo 'selected'; endif; ?>><?php echo e($term->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="assessment_type_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All types</option>
                        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type->id); ?>" <?php if((string)request('assessment_type_id') === (string)$type->id): echo 'selected'; endif; ?>><?php echo e($type->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = \App\Models\Exam::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-file-text-o me-2"></i>Exam List
                </h5>
                <span class="badge bg-light text-dark"><?php echo e($exams->count()); ?> Exams</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Term</th>
                            <th>Marks Window</th>
                            <th>Weight</th>
                            <th>Setup</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="grade-icon"><?php echo e(strtoupper(substr($exam->name, 0, 1))); ?></div>
                                        <div class="ms-3">
                                            <a href="<?php echo e(route('exams.show', $exam)); ?>" class="grade-name text-decoration-none"><?php echo e($exam->name); ?></a>
                                            <div class="description-text"><?php echo e($exam->assessmentType?->name); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="term-badge"><?php echo e($exam->term?->name); ?></span></td>
                                <td>
                                    <?php if($exam->marks_open_date && $exam->marks_close_date): ?>
                                        <span class="year-text">
                                            <?php echo e($exam->marks_open_date->format('d M')); ?> – <?php echo e($exam->marks_close_date->format('d M Y')); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted description-empty"><i class="fa fa-minus me-1"></i>Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($exam->weight !== null): ?>
                                        <span class="amount-text"><?php echo e(number_format((float) $exam->weight, 0)); ?>%</span>
                                    <?php else: ?>
                                        <span class="text-muted description-empty">Reported separately</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="year-text"><?php echo e($exam->classes_count); ?> class rows · <?php echo e($exam->subjects_count); ?> learning areas</span>
                                </td>
                                <td>
                                    <span class="badge <?php echo e($statusBadge($exam->status)); ?>"><?php echo e($exam->effectiveState()); ?></span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo e(route('exams.show', $exam)); ?>" class="btn btn-sm btn-light" title="Manage Exam">
                                            <i class="fa fa-cog"></i>
                                        </a>
                                        <?php if($exam->canEditDetails()): ?>
                                            <a href="<?php echo e(route('exams.edit', $exam)); ?>" class="btn btn-sm btn-light" title="Edit Exam">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if($exam->canBeDeleted()): ?>
                                            <form method="POST" action="<?php echo e(route('exams.destroy', $exam)); ?>"
                                                  onsubmit="return confirm('Delete this draft exam?');">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-sm btn-danger" title="Delete Draft Exam">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-2">No exams found</p>
                                        <small class="d-block mb-3">
                                            Create an exam for this academic year. Make sure you have
                                            <a href="<?php echo e(route('assessment-types.index')); ?>">assessment types</a> first.
                                        </small>
                                        <a href="<?php echo e(route('exams.create')); ?>" class="btn btn-success">
                                            <i class="fa fa-plus me-2"></i>Create Exam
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

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/index.blade.php ENDPATH**/ ?>