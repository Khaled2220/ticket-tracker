@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">Edit Project</h2>
        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')

                    @include('projects.form-fields')

                    <div class="d-flex flex-wrap align-items-center gap-3 mt-4">

                        <button type="submit" class="btn-save">
                            Update 
                        </button>

                        <a href="{{ route('projects.index') }}" class="btn-edit text-decoration-none">
                            Back
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection

