@extends('layouts.app')
@section('main')

<div class="main-wrapper settings-page">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">School</h4>
                <p class="mb-0">This name, logo and motto appear on the report card</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('settings.index') }}" class="btn btn-light">Back to settings</a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="settings-card">
        <form method="POST" action="{{ route('settings.school.update') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-6">
                <label class="form-label" for="school_name">School name</label>
                <input type="text" name="school_name" id="school_name" class="form-control" required maxlength="255" value="{{ old('school_name', $school->school_name) }}">
                @error('school_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="motto">Motto</label>
                <input type="text" name="motto" id="motto" class="form-control" maxlength="180" value="{{ old('motto', $motto) }}">
                @error('motto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required value="{{ old('email', $school->email) }}">
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="phone">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" required maxlength="15" value="{{ old('phone', $school->phone) }}">
                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="logo">Logo</label>
                <input type="file" name="logo" id="logo" class="form-control" accept="image/png,image/jpeg">
                <div class="form-text">PNG or JPG, up to 2 MB.</div>
                @error('logo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="address">Address</label>
                <textarea name="address" id="address" class="form-control" rows="2">{{ old('address', $school->address) }}</textarea>
                @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            @if($school->logoUrl())
                <div class="col-12">
                    <img src="{{ $school->logoUrl() }}" alt="Current logo" style="height: 72px; width: auto; object-fit: contain;">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo">
                        <label class="form-check-label" for="remove_logo">Remove logo</label>
                    </div>
                </div>
            @endif
            <div class="col-12">
                <button class="btn btn-success">Save school</button>
            </div>
        </form>
    </div>
</div>

@include('settings._theme')
@endsection
