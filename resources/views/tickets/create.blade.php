@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">
                Create Ticket
            </h2>
        </div>

        @include('components.alert-success')
        @include('components.validation-errors')

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <form method="POST" action="{{ route('tickets.store') }}">
                    @csrf

                    <div class="mb-4">

                        <label for="project_id" class="form-label">
                            Project
                        </label>

                        <select name="project_id" id="project_id" class="form-select @error('project_id') is-invalid @enderror" required>

                            <option value="">Select Project</option>

                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('project_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    @include('tickets.form-fields')

                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <button type="submit" class="btn-save">
                            Create Ticket
                        </button>

                        <a href="{{ route('tickets.index') }}" class="btn-edit text-decoration-none">
                            Back
                        </a>

                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
