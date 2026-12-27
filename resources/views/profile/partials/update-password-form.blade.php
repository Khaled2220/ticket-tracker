<section>

    <header class="mb-4">

        <h2 class="h5 fw-semibold">
            {{ __('Update Password') }}
        </h2>

        <p class="text-secondary small mb-0">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>

    </header>

    <form method="POST" action="{{ route('password.update') }}">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label for="update_password_current_password" class="form-label">
                {{ __('Current Password') }}
            </label>

            <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">

            @if($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('current_password') }}
                </div>
            @endif

        </div>

        <div class="mb-3">

            <label for="update_password_password" class="form-label">
                {{ __('New Password') }}
            </label>

            <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">

            @if($errors->updatePassword->has('password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password') }}
                </div>
            @endif

        </div>

        <div class="mb-3">

            <label for="update_password_password_confirmation" class="form-label">
                {{ __('Confirm Password') }}
            </label>

            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">

            @if($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </div>
            @endif

        </div>

        <div class="d-flex align-items-center gap-3">

            <button type="submit" class="btn-save">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')

                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="small text-secondary mb-0">

                    {{ __('Saved') }}

                </p>

            @endif

        </div>
    </form>

</section>
