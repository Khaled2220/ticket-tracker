@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Ticket
            </h2>
        </div>
    </div>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('components.alert-success')

            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('tickets.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="project_id">Project</label>

                        <select name="project_id" id="project_id" required>
                            <option value="">Select Project</option>

                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p>{{ $message }}</p>
                        @enderror
                    </div>

                    @include('tickets.form-fields')

                    <button type="submit">Create Ticket</button>

                    <a href="{{ route('tickets.index') }}">Cancel</a>
                </form>
            </div>
            
            <a href="{{ route('tickets.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                Back to Tickets
            </a>
        </div>
    </div>

@endsection
