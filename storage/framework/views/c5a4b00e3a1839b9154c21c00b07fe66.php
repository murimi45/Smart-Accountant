<div class="report-sheet">
    <table class="letterhead">
        <tr>
            <td class="logo-cell">
                <?php if(!empty($document['school']['logo'])): ?>
                    <img class="school-logo" src="<?php echo e($document['school']['logo']); ?>" alt="">
                <?php else: ?>
                    <div class="logo-mark"><?php echo e(strtoupper(substr($document['school']['name'], 0, 1))); ?></div>
                <?php endif; ?>
            </td>
            <td class="letterhead-center">
                <div class="report-school"><?php echo e($document['school']['name']); ?></div>
                <?php if(!empty($document['school']['motto'])): ?>
                    <div class="report-motto"><?php echo e($document['school']['motto']); ?></div>
                <?php endif; ?>
                <div class="report-contact">
                    <?php echo e($document['school']['address']); ?>

                    <?php if(!empty($document['school']['phone'])): ?> · <?php echo e($document['school']['phone']); ?> <?php endif; ?>
                    <?php if(!empty($document['school']['email'])): ?> · <?php echo e($document['school']['email']); ?> <?php endif; ?>
                </div>
            </td>
            <td class="term-badge">
                <div class="badge-label">Report card</div>
                <div><?php echo e($document['year']); ?></div>
                <div><?php echo e($document['term']); ?></div>
            </td>
        </tr>
    </table>

    <div class="report-title">Learner report card</div>
    <div class="report-meta"><?php echo e($document['status']); ?><?php if(!empty($document['version'])): ?> · version <?php echo e($document['version']); ?><?php endif; ?> <?php if(!empty($document['published_on'])): ?> · <?php echo e($document['published_on']); ?><?php endif; ?></div>

    <table class="report-identity">
        <tr>
            <td><span class="identity-label">Learner</span><?php echo e($document['learner']); ?></td>
            <td><span class="identity-label">Admission</span><?php echo e($document['admission']); ?></td>
            <td><span class="identity-label">Class</span><?php echo e($document['class']); ?></td>
        </tr>
    </table>

    <table class="report-results">
        <thead>
            <tr>
                <th>Learning area</th>
                <?php if($document['show_scores']): ?><th>Score</th><?php endif; ?>
                <?php if($document['show_grades']): ?><th><?php echo e($document['grade_heading']); ?></th><?php endif; ?>
                <?php if($document['show_positions']): ?><th>Position</th><?php endif; ?>
                <?php if($document['show_comments']): ?><th>Comment</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $document['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <?php echo e($subject['name']); ?>

                        <?php if(!empty($subject['detail'])): ?><div class="report-detail"><?php echo e($subject['detail']); ?></div><?php endif; ?>
                    </td>
                    <?php if($document['show_scores']): ?><td><?php echo e($subject['score']); ?></td><?php endif; ?>
                    <?php if($document['show_grades']): ?><td><?php echo e($subject['grade']); ?></td><?php endif; ?>
                    <?php if($document['show_positions']): ?><td><?php echo e($subject['position'] ?? '—'); ?></td><?php endif; ?>
                    <?php if($document['show_comments']): ?><td><?php echo e($subject['comment'] ?: '—'); ?></td><?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">No approved results for this term yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="report-summary">
        <tr>
            <td><span class="identity-label">Mean</span><?php echo e($document['mean'] !== null ? \App\Models\ExamResult::formatNumber($document['mean']).'%' : '—'); ?></td>
            <?php if($document['show_attendance']): ?>
                <td><span class="identity-label">Attendance</span><?php echo e($document['attendance']); ?></td>
            <?php endif; ?>
            <td><span class="identity-label">Next term opens</span><?php echo e($document['next_term']); ?></td>
        </tr>
    </table>

    <?php if($document['show_comments']): ?>
        <table class="report-comments">
            <tr>
                <td>
                    <span class="comment-label"><?php echo e($document['class_teacher_label']); ?></span>
                    <?php echo e($document['class_teacher_comment'] ?: '—'); ?>

                </td>
                <td>
                    <span class="comment-label"><?php echo e($document['headteacher_label']); ?><?php if(!empty($document['headteacher_name'])): ?> · <?php echo e($document['headteacher_name']); ?><?php endif; ?></span>
                    <?php echo e($document['headteacher_comment'] ?: '—'); ?>

                </td>
            </tr>
        </table>
    <?php endif; ?>

    <?php if(!empty($document['fee_line'])): ?>
        <p><strong><?php echo e($document['fee_line']); ?></strong></p>
    <?php endif; ?>
    <?php if(!empty($document['fee_warning'])): ?>
        <p class="report-warning"><?php echo e($document['fee_warning']); ?></p>
    <?php endif; ?>

    <table class="report-sign">
        <tr>
            <td>
                <?php echo e($document['class_teacher_label']); ?>

                <span class="report-line"></span>
            </td>
            <td>
                <?php echo e($document['headteacher_label']); ?>

                <span class="report-line"></span>
                <?php if(!empty($document['headteacher_name'])): ?>
                    <span class="sign-name"><?php echo e($document['headteacher_name']); ?></span>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/reports/_document.blade.php ENDPATH**/ ?>