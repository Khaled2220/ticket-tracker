@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">
                Edit User
            </h2>
        </div>

        <div class="row">
            <div class="col-12 col-lg-8 col-xl-6">

                <div class="card shadow-sm border-0">

                    <div class="card-body p-4">

                        @include('components.validation-errors')

                        <form method="POST" action="{{ route('users.update', $user) }}">
                            @csrf
                            @method('PUT')

                            @include('users.form-fields')

                            <div class="d-flex flex-wrap gap-3 mt-4">

                                <button type="submit" class="btn-save">
                                    Update
                                </button>

                                <a href="{{ route('users.index') }}" class="btn-edit text-decoration-none">
                                    Back
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
