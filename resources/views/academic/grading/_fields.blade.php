@php
    $currentKind = old('kind', $scheme?->kind ?? 'marks');
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required maxlength="100" value="{{ old('name', $scheme?->name ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Type</label>
        <select name="kind" class="form-select" id="scheme-kind" @disabled(! empty($lockedKind))>
            @foreach(\App\Models\GradingScheme::KINDS as $value => $label)
                <option value="{{ $value }}" @selected($currentKind === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if(! empty($lockedKind))
            <input type="hidden" name="kind" value="{{ $scheme?->kind }}">
        @endif
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="active" @selected(old('status', $scheme?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $scheme?->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" maxlength="1000" value="{{ old('description', $scheme?->description ?? '') }}">
    </div>
    <div class="col-md-6">
        <div class="form-check mt-2">
            <input type="hidden" name="is_default" value="0">
            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="scheme-default"
                   @checked(old('is_default', $scheme?->is_default ?? false))>
            <label class="form-check-label" for="scheme-default">Use as the default for this type</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-check mt-2">
            <input type="hidden" name="rankings_enabled" value="0">
            <input class="form-check-input" type="checkbox" name="rankings_enabled" value="1" id="scheme-rank"
                   @checked(old('rankings_enabled', $scheme?->rankings_enabled ?? false))>
            <label class="form-check-label" for="scheme-rank">Rank learners in this scheme</label>
            <div class="form-hint">Leave this unticked and learners are not ranked. It works for marks and for CBC.</div>
        </div>
    </div>
</div>
