@extends('layouts.app')
@section('main')

<div class="main-wrapper settings-page">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">Structure</h4>
                <p class="mb-0">The school calendar and class list used by fees and academics</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('settings.index') }}" class="btn btn-light">Back to settings</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @foreach([
            ['Academic years', 'academic-years.index', 'fa-regular fa-calendar'],
            ['Terms', 'termlist', 'fa-solid fa-list-ol'],
            ['Classes', 'classlist', 'fa-solid fa-chalkboard'],
            ['Streams', 'streams.index', 'fa-solid fa-layer-group'],
        ] as [$title, $route, $icon])
            <div class="col-md-6">
                <a href="{{ route($route) }}" class="hub-card">
                    <span class="hub-icon"><i class="{{ $icon }}"></i></span>
                    <span class="hub-copy">
                        <span class="hub-title">{{ $title }}</span>
                    </span>
                </a>
            </div>
        @endforeach
    </div>
</div>

@include('settings._theme')
@endsection
