@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Ticket
            </h2>
        </div>
    </div>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('components.alert-success')

            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')

                    @include('tickets.form-fields')

                    <button type="submit" class="btn-save">Save Changes</button>

                    <a href="{{ route('tickets.index') }} "class="inline-block bg-[#000080] hover:bg-[#000066] text-white px-4 py-2 rounded-md">Cancel</a>
                </form>
            </div>
        </div>
    </div>

@endsection
