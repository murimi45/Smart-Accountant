<div class="card filter-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Academic year</label>
                <select name="academic_year_id" class="form-select" onchange="this.form.term_id.value=''; this.form.submit()">
                    @foreach($years as $year)
                        <option value="{{ $year->id }}" @selected((int) $yearId === (int) $year->id)>
                            {{ $year->name }} @if($year->is_current)(Active)@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Term</label>
                <select name="term_id" class="form-select" onchange="this.form.submit()">
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}" @selected((int) $termId === (int) $term->id)>{{ $term->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Learner</label>
                <div class="d-flex gap-2">
                    <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Name or admission">
                    <button class="btn btn-light">Find</button>
                </div>
            </div>
        </form>
    </div>
</div>
