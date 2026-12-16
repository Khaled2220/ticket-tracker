@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Project
            </h2>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')

                    @include('projects.form-fields')

                    <div class="flex items-center gap-3">
                        <button type="submit" class="btn-save">
                            Update Project
                        </button>

                        <a href="{{ route('projects.index') }}" class="inline-block bg-[#000080] hover:bg-[#000066] text-white px-4 py-2 rounded-md">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
