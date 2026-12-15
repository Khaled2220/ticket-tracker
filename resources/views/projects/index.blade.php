@extends('layouts.app')

@section('title', 'Projects')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Projects
            </h2>

            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-save">
                    Add Project
                </a>
            @endcan
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @include('components.alert-success')
            @include('components.validation-errors')
            
            
            <div class="bg-white rounded shadow">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Projects List</h3>

                    @forelse ($projects as $project)
                        <div class="border-b py-5 last:border-0">
                            <div class="flex justify-between items-start">

                                <div>
                                    <h4 class="font-semibold text-lg">
                                        {{ $project->name }}

                                        @can('view', $project)
                                            <a href="{{ route('projects.members', $project) }}" class="btn-save">
                                                Open
                                            </a>
                                        @endcan
                                    </h4>

                                    <p class="text-gray-600 mt-1">
                                        {{ $project->description ?: 'No description' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">

                                    @can('update', $project)
                                        <a href="{{ route('projects.edit', $project) }}" class="btn-edit">
                                            Edit
                                        </a>

                                        <a href="{{ route('projects.members', $project) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                            Manage Members
                                        </a>
                                    @endcan

                                    @can('delete', $project)
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Are you sure you want to delete this project?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan

                                </div>
                            </div>

                        </div>
                    @empty
                        <p class="text-gray-500">No projects found.</p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>

@endsection

