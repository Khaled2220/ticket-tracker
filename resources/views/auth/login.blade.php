@extends('layouts.guest')

@section('title', 'Login')

@section('content')

    <div class="mb-4 text-center">
        <h2 class="fw-semibold">
            Login
        </h2>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">

            <label for="email" class="form-label">
                {{ __('Email') }}
            </label>

            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="mb-3">

            <label for="password" class="form-label">
                {{ __('Password') }}
            </label>

            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password">

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="mb-3 form-check">

            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">

            <label for="remember_me" class="form-check-label text-secondary">
                {{ __('Remember me') }}
            </label>

        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

            @if (Route::has('password.request'))

                <a class="small text-secondary" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>

            @endif

            <button type="submit" class="btn-save">
                {{ __('Log in') }}
            </button>

        </div>
    </form>

@endsection
