<?php $__env->startSection('main'); ?>

<?php
    $statusBadge = fn ($s) => match ($s) {
        'submitted', 'approved', 'published' => 'badge-success',
        'under_review', 'locked' => 'badge-warning',
        'returned' => 'badge-info',
        default => 'badge-muted',
    };
?>

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Marks</h4>
                <p class="text-muted mb-0">Enter marks for the classes and learning areas you teach</p>
            </div>
        </div>
    </div>

    <?php echo $__env->make('academic.exams._alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card table-card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-pencil me-2"></i>My registers</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $exam = $row['exam'];
                                $assignment = $row['assignment'];
                                $sheet = $row['sheet'];
                            ?>
                            <tr>
                                <td>
                                    <div class="grade-name"><?php echo e($exam->name); ?></div>
                                    <div class="description-text"><?php echo e($exam->effectiveState()); ?></div>
                                </td>
                                <td><?php echo e($assignment->classStreamLabel()); ?></td>
                                <td><?php echo e($assignment->subject?->name); ?></td>
                                <td>
                                    <span class="badge <?php echo e($sheet ? $statusBadge($sheet->status) : 'badge-muted'); ?>">
                                        <?php echo e($sheet ? $sheet->statusLabel() : 'Not started'); ?>

                                    </span>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-success" href="<?php echo e(route('teacher.marks.show', ['exam' => $exam, 'class' => $assignment->class_id, 'subject' => $assignment->subject_id, 'stream' => $assignment->stream_id])); ?>">
                                        <?php echo e($sheet && ! $sheet->isEditable() ? 'View' : 'Enter marks'); ?>

                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 empty-state">
                                    <p class="mb-0">No exams are ready for your classes yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($review->isNotEmpty()): ?>
        <div class="card table-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-search me-2"></i>Waiting for your review</h5>
            </div>
            <div class="card-body p-0">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Class</th>
                            <th>Learning area</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $review; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sheet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($sheet->exam?->name); ?></td>
                                <td><?php echo e($sheet->classStreamLabel()); ?></td>
                                <td><?php echo e($sheet->subject?->name); ?></td>
                                <td><span class="badge <?php echo e($statusBadge($sheet->status)); ?>"><?php echo e($sheet->statusLabel()); ?></span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="<?php echo e(route('teacher.marks.show', ['exam' => $sheet->exam_id, 'class' => $sheet->class_id, 'subject' => $sheet->subject_id, 'stream' => $sheet->stream_id])); ?>">Open</a>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.teacher', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/teacher/marks/index.blade.php ENDPATH**/ ?>