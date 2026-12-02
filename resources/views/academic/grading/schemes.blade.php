@extends('layouts.app')
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h4 class="mb-1">Grading schemes</h4>
                <p class="text-muted mb-0">Boundaries for letters, points or CBC levels. Rankings are off unless you turn them on.</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <form method="POST" action="{{ route('grading-schemes.defaults') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-light"><i class="fa fa-magic me-2"></i>Add suggested schemes</button>
                </form>
            </div>
        </div>
    </div>

    @include('academic.exams._nav')
    @include('academic.exams._alerts')

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Schemes</h5></div>
        <div class="table-responsive">
            <table class="table fee-table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Bands</th>
                        <th>Rankings</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schemes as $scheme)
                        <tr>
                            <td>
                                <div class="grade-name">{{ $scheme->name }}</div>
                                @if($scheme->is_default)<div class="description-text">Default for this type</div>@endif
                            </td>
                            <td>{{ $scheme->kindLabel() }}</td>
                            <td>{{ $scheme->bands_count }}</td>
                            <td>{{ $scheme->allowsRankings() ? 'On' : 'Off' }}</td>
                            <td>{{ ucfirst($scheme->status) }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-light" href="{{ route('grading-schemes.edit', $scheme) }}">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 empty-state">No grading schemes yet. Add one below, or start from the suggested set.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">New scheme</h5></div>
        <div class="card-body form-body">
            <form method="POST" action="{{ route('grading-schemes.store') }}">
                @csrf
                @include('academic.grading._fields', ['scheme' => null, 'lockedKind' => false])
                @include('academic.grading._bands', ['bands' => []])
                <div class="form-actions mt-3">
                    <button class="btn btn-success"><i class="fa fa-save me-2"></i>Save scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('academic.exams._styles')
@endsection
