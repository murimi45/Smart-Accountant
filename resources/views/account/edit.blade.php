@extends(auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.app')
@section('main')

<div class="main-wrapper app-form">
    <div class="page-header mb-4">
        <h4 class="mb-1">Account</h4>
        <p class="text-muted mb-0">Your sign-in details</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card table-card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted">Name</div>
                    <div>{{ $user->displayName() }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Email</div>
                    <div>{{ $user->email }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header"><h5 class="mb-0">Change password</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('account.password') }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label" for="current_password">Current password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
                    @error('current_password', 'updatePassword')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="password">New password</label>
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
                    @error('password', 'updatePassword')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
                <div class="col-12">
                    <button class="btn btn-success">Update password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@include('layouts.partials.app-form')
@endsection
