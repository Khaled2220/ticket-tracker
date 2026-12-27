@extends('layouts.app')

@section('title', 'Users Management')

@section('content')

    <div class="container-fluid">

        @include('components.alert-success')
        @include('components.validation-errors')

        @can('create', App\Models\User::class)
            <div class="mb-4">
                <a href="{{ route('users.create') }}" class="btn-save text-decoration-none">
                    Create User
                </a>
            </div>
        @endcan

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">
                    All Users
                </h3>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($users as $user)

                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ ucfirst($user->role->value) }}</td>

                                    <td>
                                        <div class="d-flex flex-wrap align-items-center gap-2">

                                            @can('update', $user)
                                                <a href="{{ route('users.edit', $user) }}" class="btn-edit text-decoration-none">
                                                    Edit
                                                </a>
                                            @endcan

                                            @can('delete', $user)
                                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn-delete">
                                                        Delete
                                                    </button>

                                                </form>
                                            @endcan

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        No users found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
