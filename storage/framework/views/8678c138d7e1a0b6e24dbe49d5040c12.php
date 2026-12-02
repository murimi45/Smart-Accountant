<?php $__env->startSection('main'); ?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1"><?php echo e($student->full_name); ?></h4>
                <p class="text-muted mb-0"><?php echo e($termModel->name); ?> · <?php echo e($document['status']); ?></p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="<?php echo e(route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termModel->id])); ?>" class="btn btn-light">Back</a>
                <a href="<?php echo e(route($routes['pdf'], ['student' => $student, 'term_id' => $termModel->id])); ?>" class="btn btn-light">PDF</a>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-body">
            <style><?php echo $__env->make('academic.reports._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></style>
            <?php echo $__env->make('academic.reports._document', ['document' => $document], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Comments</h5></div>
        <div class="card-body form-body">
            <form method="POST" action="<?php echo e(route($routes['update'], $student)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="term_id" value="<?php echo e($termModel->id); ?>">
                <?php $__currentLoopData = $document['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(in_array($subject['subject_id'], $editableSubjects, true)): ?>
                        <div class="mb-3">
                            <label class="form-label"><?php echo e($subject['name']); ?></label>
                            <textarea name="subjects[<?php echo e($subject['subject_id']); ?>]" rows="2" class="form-control" maxlength="1000"><?php echo e(old('subjects.'.$subject['subject_id'], $subject['comment'])); ?></textarea>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($canEditClass): ?>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e($document['class_teacher_label']); ?></label>
                        <textarea name="class_teacher_comment" rows="2" class="form-control" maxlength="1000"><?php echo e(old('class_teacher_comment', $document['class_teacher_comment'])); ?></textarea>
                    </div>
                <?php endif; ?>
                <?php if($canPublish): ?>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e($document['headteacher_label']); ?></label>
                        <textarea name="headteacher_comment" rows="2" class="form-control" maxlength="1000"><?php echo e(old('headteacher_comment', $document['headteacher_comment'])); ?></textarea>
                    </div>
                <?php endif; ?>
                <button class="btn btn-success">Save comments</button>
            </form>
        </div>
    </div>

    <?php if($canPublish): ?>
        <form method="POST" action="<?php echo e(route($routes['publish'], $student)); ?>" class="mb-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="term_id" value="<?php echo e($termModel->id); ?>">
            <button class="btn btn-success"><i class="fa fa-bullhorn me-2"></i>Publish report</button>
        </form>
    <?php endif; ?>

    <?php if($card->versions->isNotEmpty()): ?>
        <div class="card table-card">
            <div class="card-header"><h5 class="mb-0">Published versions</h5></div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Published</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $card->versions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $version): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($version->version); ?></td>
                                <td><?php echo e($version->published_at?->format('d M Y H:i')); ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="<?php echo e(route($routes['version'], ['student' => $student, 'version' => $version->version, 'term_id' => $termModel->id])); ?>">Reprint</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('academic.exams._styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
    .report-school { font-size: 22px; font-weight: 700; text-align: center; }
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

<?php echo $__env->make($layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/reports/show.blade.php ENDPATH**/ ?>