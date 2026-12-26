@extends('layouts.base')

@section('title', 'Change Password')

@section('body')
@include('partials.page.head', ['title' => 'Change Password'])

<form method="POST" action="{{ route('password') }}">
    @csrf

    <div class="d-flex flex-column mb-3">
        <div>
            <label for="currentPasswordInput" class="form-label">Current Password:</label>
            <input type="password" class="form-control" id="currentPasswordInput" name="current_password" autocomplete="current-password" required>
        </div>

        <div>
            <label for="newPasswordInput" class="form-label">New Password:</label>
            <input type="password" class="form-control" id="newPasswordInput" name="password" autocomplete="new-password" minlength="{{ config('custom.password.min') }}" aria-describedby="newPasswordHelp" required>
            <div id="newPasswordHelp" class="form-text">Use at least {{ config('custom.password.min') }} characters.</div>
        </div>

        <div>
            <label for="confirmInput" class="form-label">Confirm:</label>
            <input type="password" class="form-control" id="confirmInput" name="password_confirmation" autocomplete="new-password" required>
        </div>

        <div>
            <button type="submit" class="btn btn-primary mb-3">Change Password</button>
        </div>
    </div>
</form>
@endsection
