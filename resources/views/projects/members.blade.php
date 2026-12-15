@extends('layouts.app')

@section('title', 'Project Members')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Project Members
            </h2>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('components.alert-success')

            @include('components.validation-errors')

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold mb-4">
                    {{ $project->name }}
                </h3>

                <p class="text-gray-600 mb-6">
                    {{ $project->description }}
                </p>

                @can('update', $project)
                    <h4 class="font-semibold mb-3">Add Member</h4>

                    <form method="POST" action="{{ route('projects.members.store', $project) }}" class="mb-8">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="user_id" value="Select User" />

                            <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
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
                @endcan

                <h4 class="font-semibold mb-3">Current Members</h4>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Name</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-left">Role</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($members as $user)
                                <tr>
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        {{ ucfirst($user->role->value) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @can('update', $project)
                                            <form method="POST" action="{{ route('projects.members.destroy', [$project, $user]) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Remove
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                        No members found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="{{ route('projects.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                Back to Projects
            </a>

        </div>
    </div>

@endsection
