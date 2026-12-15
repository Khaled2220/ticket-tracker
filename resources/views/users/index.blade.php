@extends('layouts.app')

@section('title', 'Users Management')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Users Management
            </h2>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

           @include('components.alert-success')

           @include('components.validation-errors')

            @can('create', App\Models\User::class)
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Create User
                    </h3>

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required/>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required/>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="password" value="Password" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required/>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="password_confirmation" value="Confirm Password" />

                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required/>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="role" value="Role" />

                            <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="user" @selected(old('role', 'user') === 'user')>
                                    User
                                </option>

                                <option value="manager" @selected(old('role') === 'manager')>
                                    Manager
                                </option>

                                <option value="admin" @selected(old('role') === 'admin')>
                                    Admin
                                </option>
                            </select>

                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <x-primary-button>
                            Create User
                        </x-primary-button>
                    </form>
                </div>
            @endcan

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        All Users
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Email</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Role</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="px-4 py-3">{{ $user->name }}</td>
                                        <td class="px-4 py-3">{{ $user->email }}</td>
                                        <td class="px-4 py-3">
                                            {{ ucfirst($user->role->value) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @can('update', $user)
                                                <details class="mb-2">
                                                    <summary class="cursor-pointer text-yellow-700 font-medium">
                                                        Edit
                                                    </summary>

                                                    <form method="POST" action="{{ route('users.update', $user) }}" class="mt-3 space-y-3">
                                                        @csrf
                                                        @method('PUT')

                                                        <x-text-input name="name" type="text" class="block w-full" :value="$user->name" required/>

                                                        <x-text-input name="email" type="email" class="block w-full" :value="$user->email" required/>

                                                        <x-text-input name="password" type="password" class="block w-full" placeholder="New password (optional)"/>

                                                        <select name="role" class="block w-full border-gray-300 rounded-md shadow-sm" required>
                                                            <option value="user" @selected($user->role->value === 'user')>User</option>
                                                            <option value="manager" @selected($user->role->value === 'manager')>Manager</option>
                                                            <option value="admin" @selected($user->role->value === 'admin')>Admin</option>
                                                        </select>

                                                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md">
                                                            Update User
                                                        </button>
                                                    </form>
                                                </details>
                                            @endcan

                                            @can('delete', $user)
                                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                            No users found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>

@endsection
