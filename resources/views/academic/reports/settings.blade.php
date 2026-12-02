@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Report card settings</h4>
                <p class="text-muted mb-0">Layout, signatures and whether fees can stop a report being published or downloaded</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('report-settings.preview') }}" class="btn btn-light">Preview</a>
                <a href="{{ route('reports.index') }}" class="btn btn-light">Open report cards</a>
            </div>
        </div>
    </div>

    @include('academic.exams._alerts')

    <div class="card table-card">
        <div class="card-body form-body">
            <form method="POST" action="{{ route('report-settings.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Presentation</label>
                        <select name="presentation" class="form-select">
                            @foreach(\App\Models\ReportCardSetting::PRESENTATIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('presentation', $settings->presentation) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fee clearance</label>
                        <select name="fee_policy" class="form-select">
                            @foreach(\App\Models\ReportCardSetting::FEE_POLICIES as $value => $label)
                                <option value="{{ $value }}" @selected(old('fee_policy', $settings->fee_policy) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-hint">Reads the learner's invoice balance for the term. Nothing is hardcoded.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Motto</label>
                        <input type="text" name="motto" class="form-control" maxlength="180" value="{{ old('motto', $settings->motto) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Headteacher name</label>
                        <input type="text" name="headteacher_name" class="form-control" maxlength="120" value="{{ old('headteacher_name', $settings->headteacher_name) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Class teacher signature label</label>
                        <input type="text" name="class_teacher_label" class="form-control" required maxlength="60" value="{{ old('class_teacher_label', $settings->class_teacher_label) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Headteacher signature label</label>
                        <input type="text" name="headteacher_label" class="form-control" required maxlength="60" value="{{ old('headteacher_label', $settings->headteacher_label) }}">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    @foreach(['show_scores' => 'Scores', 'show_grades' => 'Grades or levels', 'show_positions' => 'Positions', 'show_comments' => 'Comments', 'show_attendance' => 'Attendance', 'show_fees' => 'Fee balance'] as $name => $label)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" id="{{ $name }}" @checked(old($name, $settings->{$name}))>
                                <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-actions mt-4">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('academic.exams._styles')
@endsection
