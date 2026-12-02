<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Report cards</h4>
                <p class="text-muted mb-0">Comments, preview and publishing for the selected term</p>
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
                <div class="col-md-4">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year->id); ?>" <?php if((int) $yearId === (int) $year->id): echo 'selected'; endif; ?>><?php echo e($year->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Term</label>
                    <select name="term_id" class="form-select" onchange="this.form.submit()">
                        <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $termOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($termOption->id); ?>" <?php if($term && (int) $term->id === (int) $termOption->id): echo 'selected'; endif; ?>><?php echo e($termOption->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All classes</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classOption->id); ?>" <?php if((int) $classId === (int) $classOption->id): echo 'selected'; endif; ?>><?php echo e($classOption->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <?php if($term && $classId && $canPublish): ?>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-light" href="<?php echo e(route($routes['classPdf'], ['class' => $classId, 'term_id' => $term->id])); ?>">Download class PDF</a>
            <form method="POST" action="<?php echo e(route($routes['classPublish'], ['class' => $classId, 'term_id' => $term->id])); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="term_id" value="<?php echo e($term->id); ?>">
                <button class="btn btn-success">Publish class</button>
            </form>
        </div>
    <?php elseif($term && $classId): ?>
        <div class="mb-3">
            <a class="btn btn-light" href="<?php echo e(route($routes['classPdf'], ['class' => $classId, 'term_id' => $term->id])); ?>">Download class PDF</a>
        </div>
    <?php endif; ?>

    <div class="card table-card">
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Learner</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Fee balance</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="grade-name"><?php echo e($row['enrollment']->student?->full_name); ?></div>
                                <div class="description-text"><?php echo e($row['enrollment']->student?->admission); ?></div>
                            </td>
                            <td><?php echo e($row['enrollment']->schoolClass?->name); ?></td>
                            <td><?php echo e($row['card']?->isPublished() ? 'Published' : 'Draft'); ?></td>
                            <td>KSh <?php echo e(number_format($row['balance'], 2)); ?></td>
                            <td class="text-end">
                                <?php if($term): ?>
                                    <a class="btn btn-sm btn-light" href="<?php echo e(route($routes['show'], ['student' => $row['enrollment']->student_id, 'term_id' => $term->id])); ?>">Open</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 empty-state">No learners are enrolled for this term.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
    .report-school { font-size: 20px; font-weight: 700; text-align: center; }
    .report-motto, .report-contact, .report-title, .report-meta { text-align: center; }
    .report-title { margin-top: 8px; font-weight: 700; text-transform: uppercase; }
    .report-identity, .report-results, .report-sign { width: 100%; border-collapse: collapse; margin: 12px 0; }
    .report-identity td, .report-results th, .report-results td, .report-sign td { border: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
    .report-results th { background: #f9fafb; }
    .report-detail { color: #6b7280; font-size: 12px; }
    .report-warning { color: #92400e; }
    .report-line { display: inline-block; width: 180px; border-bottom: 1px solid #111827; height: 28px; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/reports/index.blade.php ENDPATH**/ ?>