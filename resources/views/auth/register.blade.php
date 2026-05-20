@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="auth-wrapper">
    <div class="auth-header">
        <h1>Create account</h1>
        <p>Register to access LexCase</p>
    </div>

    <div class="form-card" style="max-width:100%">
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Full name <span>*</span></label>
                <input type="text" name="name" class="form-control"
                       placeholder="Your full name"
                       value="{{ old('name') }}" autofocus>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email address <span>*</span></label>
                <input type="email" name="email" class="form-control"
                       placeholder="you@example.com"
                       value="{{ old('email') }}">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password <span>*</span></label>
                <input type="password" name="password" class="form-control"
                       placeholder="Min. 8 characters">
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Confirm password <span>*</span></label>
                <input type="password" name="password_confirmation" class="form-control"
                       placeholder="Repeat password">
            </div>

            <div class="form-actions" style="flex-direction:column">
                <button type="submit" class="btn btn-primary">Create account</button>
            </div>
        </form>
    </div>

    <div class="auth-footer">
        Already have an account? <a href="{{ route('login') }}">Log in here</a>
    </div>
</div>
@endsection