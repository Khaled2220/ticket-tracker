@extends('layouts.app')

@section('title', 'Tickets')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tickets
            </h2>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @include('components.alert-success')

            <div class="bg-white p-6 rounded shadow mb-6">
                <h3 class="text-lg font-semibold mb-4">Filter Tickets</h3>

                <form method="GET" action="{{ route('tickets.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <select name="project" class="border-gray-300 rounded-md">
                        <option value="">All Projects</option>

                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(request('project') == $project->id)>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="border-gray-300 rounded-md">
                        <option value="">All Statuses</option>

                        @foreach (App\Enums\TicketStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') == $status->value)>
                                {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="priority" class="border-gray-300 rounded-md">
                        <option value="">All Priorities</option>

                        @foreach (App\Enums\TicketPriority::cases() as $priority)
                            <option value="{{ $priority->value }}" @selected(request('priority') == $priority->value)>
                                {{ ucfirst($priority->value) }}
                            </option>
                        @endforeach
                    </select>

                    <input type="number" name="assignee" value="{{ request('assignee') }}" placeholder="Assignee ID" class="border-gray-300 rounded-md">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title" class="border-gray-300 rounded-md">

                    <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                        Apply Filters
                    </button>
                </form>
            </div>

            <div class="bg-white rounded shadow">
                <div class="p-6">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Tickets List</h3>

                        @can('create', App\Models\Ticket::class)
                            <a href="{{ route('tickets.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                Create Ticket
                            </a>
                        @endcan
                    </div>

                    @forelse ($tickets as $ticket)
                        <div class="border-b py-5 last:border-0">
                            <div class="flex flex-col md:flex-row md:justify-between gap-4">
                                <div>
                                    <h4 class="font-semibold text-lg">{{ $ticket->title }}</h4>
                                    <p class="text-gray-600">{{ $ticket->description }}</p>

                                    <div class="text-sm text-gray-500 mt-2 space-y-1">
                                        <p>Project: {{ $ticket->project->name }}</p>
                                        <p>Created by: {{ $ticket->creator->name }}</p>
                                        <p>Assigned to: {{ $ticket->assignee?->name ?? 'Unassigned' }}</p>
                                        <p>Category: {{ $ticket->category->value }}</p>
                                        <p>Priority: {{ $ticket->priority->value }}</p>
                                        <p>Status: {{ str_replace('_', ' ', $ticket->status->value) }}</p>
                                        <p>Due date: {{ $ticket->due_date?->toDateString() ?? 'Not set' }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2 items-start">
                                    @can('update', $ticket)
                                        @if ($ticket->status !== App\Enums\TicketStatus::CLOSED)
                                            <a href="{{ route('tickets.edit', $ticket) }}" class="bg-yellow-400 text-gray-900 px-3 py-2 rounded">
                                                Edit
                                            </a>
                                        @endif
                                    @endcan

                                    <a href="{{ route('comments.index', $ticket) }}" class="bg-gray-700 text-white px-3 py-2 rounded">
                                        Comments
                                    </a>

                                    @can('delete', $ticket)
                                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-600 text-white px-3 py-2 rounded">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>

                            @can('updateStatus', $ticket)
                                <form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}" class="mt-4 flex flex-wrap gap-2 items-center">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="border-gray-300 rounded-md">
                                        @if ($ticket->status === App\Enums\TicketStatus::CLOSED)
                                            <option value="{{ App\Enums\TicketStatus::OPEN->value }}">Open</option>
                                        
                                        @else
                                            @foreach (App\Enums\TicketStatus::cases() as $status)
                                                <option value="{{ $status->value }}" @selected($ticket->status === $status)>
                                                    {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>

                                    <button type="submit" class="bg-green-600 text-white px-3 py-2 rounded">
                                        Update Status
                                    </button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-gray-500">No tickets found.</p>
                    @endforelse

                    <div class="mt-6">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
