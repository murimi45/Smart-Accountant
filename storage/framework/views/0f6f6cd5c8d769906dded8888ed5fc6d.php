<?php
    $currentKind = old('kind', $scheme?->kind ?? 'marks');
?>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required maxlength="100" value="<?php echo e(old('name', $scheme?->name ?? '')); ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Type</label>
        <select name="kind" class="form-select" id="scheme-kind" <?php if(! empty($lockedKind)): echo 'disabled'; endif; ?>>
            <?php $__currentLoopData = \App\Models\GradingScheme::KINDS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if($currentKind === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if(! empty($lockedKind)): ?>
            <input type="hidden" name="kind" value="<?php echo e($scheme?->kind); ?>">
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="active" <?php if(old('status', $scheme?->status ?? 'active') === 'active'): echo 'selected'; endif; ?>>Active</option>
            <option value="inactive" <?php if(old('status', $scheme?->status ?? '') === 'inactive'): echo 'selected'; endif; ?>>Inactive</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" maxlength="1000" value="<?php echo e(old('description', $scheme?->description ?? '')); ?>">
    </div>
    <div class="col-md-6">
        <div class="form-check mt-2">
            <input type="hidden" name="is_default" value="0">
            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="scheme-default"
                   <?php if(old('is_default', $scheme?->is_default ?? false)): echo 'checked'; endif; ?>>
            <label class="form-check-label" for="scheme-default">Use as the default for this type</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-check mt-2">
            <input type="hidden" name="rankings_enabled" value="0">
            <input class="form-check-input" type="checkbox" name="rankings_enabled" value="1" id="scheme-rank"
                   <?php if(old('rankings_enabled', $scheme?->rankings_enabled ?? false)): echo 'checked'; endif; ?>>
            <label class="form-check-label" for="scheme-rank">Rank learners in this scheme</label>
            <div class="form-hint">Leave this unticked and learners are not ranked. It works for marks and for CBC.</div>
        </div>
    </div>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/grading/_fields.blade.php ENDPATH**/ ?>