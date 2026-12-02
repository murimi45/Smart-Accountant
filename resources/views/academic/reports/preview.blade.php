@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Report card preview</h4>
                <p class="text-muted mb-0">A sample learner using this school's logo, motto and print options</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('report-settings.preview-pdf') }}" class="btn btn-light">Download PDF</a>
                <a href="{{ route('report-settings.edit') }}" class="btn btn-light">Back to settings</a>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body">
            <style>@include('academic.reports._styles')</style>
            @include('academic.reports._document', ['document' => $document])
        </div>
    </div>
</div>
@endsection
