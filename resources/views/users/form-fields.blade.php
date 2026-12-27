@php($user = $user ?? null)

<div class="mb-3">

    <label for="name" class="form-label">
        Name
    </label>

    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user?->name) }}" required>

    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="email" class="form-label">
        Email
    </label>

    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user?->email) }}" required>

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="password" class="form-label">
        {{ isset($user) ? 'New Password' : 'Password' }}
    </label>

    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" {{ !isset($user) ? 'required' : '' }} placeholder="{{ isset($user) ? 'Leave blank to keep current password' : '' }}">

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="password_confirmation" class="form-label">
        Confirm Password
    </label>

    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" {{ !isset($user) ? 'required' : '' }}>

</div>

<div class="mb-3">

    <label for="role" class="form-label">
        Role
    </label>

    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>

        <option value="user" @selected(old('role', $user?->role->value ?? 'user') === 'user')>
            User
        </option>

        <option value="manager" @selected(old('role', $user?->role->value) === 'manager')>
            Manager
        </option>

        <option value="admin" @selected(old('role', $user?->role->value) === 'admin')>
            Admin
        </option>

    </select>

    @error('role')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
