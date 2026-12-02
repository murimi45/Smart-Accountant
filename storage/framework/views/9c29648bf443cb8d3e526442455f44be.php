<?php
    $bandRows = old('bands');
    if ($bandRows === null) {
        $bandRows = [];
        foreach ($bands as $band) {
            $bandRows[] = [
                'label' => $band->label ?? $band['label'] ?? '',
                'min_percent' => $band->min_percent ?? $band['min_percent'] ?? '',
                'max_percent' => $band->max_percent ?? $band['max_percent'] ?? '',
                'points' => $band->points ?? $band['points'] ?? '',
                'remark' => $band->remark ?? $band['remark'] ?? '',
            ];
        }
        if ($bandRows === []) {
            $bandRows = array_fill(0, 4, ['label' => '', 'min_percent' => '', 'max_percent' => '', 'points' => '', 'remark' => '']);
        } else {
            $bandRows[] = ['label' => '', 'min_percent' => '', 'max_percent' => '', 'points' => '', 'remark' => ''];
        }
    }
?>

<div class="table-responsive">
    <table class="table fee-table mb-0" id="band-table">
        <thead>
            <tr>
                <th>Label</th>
                <th>From %</th>
                <th>To %</th>
                <th>Points</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $bandRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $band): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><input type="text" name="bands[<?php echo e($i); ?>][label]" class="form-control" maxlength="30" value="<?php echo e($band['label'] ?? ''); ?>"></td>
                    <td><input type="number" step="0.01" min="0" max="100" name="bands[<?php echo e($i); ?>][min_percent]" class="form-control" value="<?php echo e($band['min_percent'] ?? ''); ?>"></td>
                    <td><input type="number" step="0.01" min="0" max="100" name="bands[<?php echo e($i); ?>][max_percent]" class="form-control" value="<?php echo e($band['max_percent'] ?? ''); ?>"></td>
                    <td><input type="number" step="0.01" min="0" max="100" name="bands[<?php echo e($i); ?>][points]" class="form-control" value="<?php echo e($band['points'] ?? ''); ?>"></td>
                    <td><input type="text" name="bands[<?php echo e($i); ?>][remark]" class="form-control" maxlength="150" value="<?php echo e($band['remark'] ?? ''); ?>"></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<p class="form-hint mt-2 mb-0">Percentages are inclusive. Leave a row blank to ignore it. Bands must not overlap. CBC levels use the same table and never produce a position.</p>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/grading/_bands.blade.php ENDPATH**/ ?>