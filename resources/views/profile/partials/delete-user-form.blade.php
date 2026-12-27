<section>

    <header class="mb-4">

        <h2 class="h5 fw-semibold">
            {{ __('Delete Account') }}
        </h2>

        <p class="text-secondary small">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>

    </header>

    <button type="button" class="btn-delete" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
        {{ __('Delete Account') }}
    </button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-label" aria-hidden="true"
         x-data
         x-init="
            if ({{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }}) {
                bootstrap.Modal.getOrCreateInstance($el).show();
            }
         ">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form method="POST" action="{{ route('profile.destroy') }}">

                    @csrf
                    @method('DELETE')

                    <div class="modal-header">

                        <h5 class="modal-title fw-semibold" id="confirm-user-deletion-label">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                    </div>

                    <div class="modal-body">

                        <p class="text-secondary">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div class="mt-3">

                            <label for="password" class="form-label">
                                {{ __('Password') }}
                            </label>

                            <input id="password" name="password" type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" placeholder="{{ __('Password') }}" autocomplete="current-password">

                            @if($errors->userDeletion->has('password'))
                                <div class="invalid-feedback">
                                    {{ $errors->userDeletion->first('password') }}
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('Cancel') }}
                        </button>

                        <button type="submit" class="btn-delete">
                            {{ __('Delete Account') }}
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

</section>
