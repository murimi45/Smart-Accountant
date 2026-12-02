@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Edit {{ $scheme->name }}</h4>
                <p class="text-muted mb-0">Changing boundaries recalculates approved results that use this scheme.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('grading-schemes.index') }}" class="btn btn-light"><i class="fa fa-arrow-left me-2"></i>Back</a>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    <div class="card table-card mb-4">
        <div class="card-body form-body">
            <form method="POST" action="{{ route('grading-schemes.update', $scheme) }}">
                @csrf
                @method('PUT')
                @include('academic.grading._fields', ['scheme' => $scheme])
                @include('academic.grading._bands', ['bands' => $scheme->bands])
                <div class="form-actions mt-3">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Update scheme</button>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('grading-schemes.destroy', $scheme) }}" onsubmit="return confirm('Remove this grading scheme?');">
        @csrf
        @method('DELETE')
        <button class="btn btn-light text-danger"><i class="fa fa-trash me-2"></i>Delete scheme</button>
    </form>
</div>

@include('academic.exams._styles')
@endsection
