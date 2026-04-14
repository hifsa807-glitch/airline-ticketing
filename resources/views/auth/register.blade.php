@extends('layouts.auth')

@section('title', 'Register — Airline System')

@section('content')

<div class="auth-title">Create account</div>
<div class="auth-sub">Join us and start booking flights</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="grid-2">
        <div class="field-group">
            <label class="field-label">First name</label>
            <input class="field-input {{ $errors->has('name') ? 'input-error' : '' }}"
                   type="text" name="first_name" value="{{ old('first_name') }}"
                   placeholder="Ali" autofocus>
        </div>
        <div class="field-group">
            <label class="field-label">Last name</label>
            <input class="field-input"
                   type="text" name="last_name" value="{{ old('last_name') }}"
                   placeholder="Hassan">
        </div>
    </div>
    @error('name')
        <div class="field-error" style="margin-top:-10px;margin-bottom:12px;">{{ $message }}</div>
    @enderror

    <div class="field-group">
        <label class="field-label">Email address</label>
        <input class="field-input {{ $errors->has('email') ? 'input-error' : '' }}"
               type="email" name="email" value="{{ old('email') }}"
               placeholder="you@example.com">
        @error('email')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="grid-2">
        <div class="field-group">
            <label class="field-label">Password</label>
            <input class="field-input {{ $errors->has('password') ? 'input-error' : '' }}"
                   type="password" name="password" placeholder="Min 8 chars">
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="field-group">
            <label class="field-label">Confirm</label>
            <input class="field-input"
                   type="password" name="password_confirmation" placeholder="Repeat">
        </div>
    </div>

    <button type="submit" class="submit-btn gold-btn">Create Account</button>
</form>

<div class="switch-link">
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
</div>

@endsection