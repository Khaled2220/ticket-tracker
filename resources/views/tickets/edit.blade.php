@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">
                Edit Ticket
            </h2>
        </div>

        @include('components.alert-success')
        @include('components.validation-errors')

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')

                    @include('tickets.form-fields')

                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <button type="submit" class="btn-save">
                            Save 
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
