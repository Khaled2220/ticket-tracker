@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')

    <div class="mb-4 text-center">
        <h2 class="fw-semibold">
            Reset Password
        </h2>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">

            <label for="email" class="form-label">
                {{ __('Email') }}
            </label>

            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">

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

            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password">

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="mb-3">

            <label for="password_confirmation" class="form-label">
                {{ __('Confirm Password') }}
            </label>

            <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" required autocomplete="new-password">

            @error('password_confirmation')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="d-flex justify-content-end mt-4">

            <button type="submit" class="btn-save">
                {{ __('Reset Password') }}
            </button>

        </div>
    </form>

@endsection
