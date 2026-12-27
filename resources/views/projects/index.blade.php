@extends('layouts.app')

@section('title', 'Projects')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-save text-decoration-none">
                    Add Project
                </a>
            @endcan
        </div>

        @include('components.alert-success')

        @include('components.validation-errors')

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">All Projects</h3>

                @forelse ($projects as $project)

                    <div class="border-bottom py-4">

                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">

                            <div class="flex-grow-1">

                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                                    <h4 class="h5 fw-semibold mb-0">
                                        {{ $project->name }}
                                    </h4>
                                </div>

                                <p class="text-secondary mb-0">
                                    {{ $project->description ?: 'No description' }}
                                </p>

                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2">

                                @can('update', $project)

                                    <a href="{{ route('projects.edit', $project) }}" class="btn-edit text-decoration-none">
                                        Edit
                                    </a>

                                    <a href="{{ route('projects.members', $project) }}" class="btn-save text-decoration-none">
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

                    <div class="alert alert-secondary mb-0">
                        No projects found.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

@endsection
