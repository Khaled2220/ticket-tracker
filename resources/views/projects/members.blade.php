@extends('layouts.app')

@section('title', 'Project Members')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">Project Members</h2>
        </div>

        @include('components.alert-success')
        @include('components.validation-errors')

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-2">
                    {{ $project->name }}
                </h3>

                <p class="text-secondary mb-4">
                    {{ $project->description }}
                </p>

                @can('update', $project)

                    <div class="border rounded p-3 mb-4">

                        <h4 class="h6 fw-semibold mb-3">
                            Add Member
                        </h4>

                        <form method="POST" action="{{ route('projects.members.store', $project) }}">

                            @csrf

                            <div class="mb-3">

                                <label for="user_id" class="form-label">
                                    Select User
                                </label>

                                <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>

                                    <option value="">Select a member</option>

                                    @foreach ($availableUsers as $user)
                                        <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach

                                </select>

                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />

                            </div>

                            <button type="submit" class="btn-save">
                                Add Member
                            </button>

                        </form>
                    </div>

                @endcan

                <h4 class="h5 fw-semibold mb-3">
                    Current Members
                </h4>

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($members as $user)

                                <tr>

                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role->value) }}</td>

                                    <td>
                                        @can('update', $project)
                                            <form method="POST" action="{{ route('projects.members.destroy', [$project, $user]) }}" onsubmit="return confirm('Are you sure you want to remove this member?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Delete
                                                </button>

                                            </form>

                                        @endcan
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        No members found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('projects.index') }}" class="btn-edit text-decoration-none">
                Back 
            </a>
        </div>
    </div>

@endsection
