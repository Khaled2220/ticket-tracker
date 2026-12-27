@extends('layouts.app')

@section('title', request()->routeIs('tickets.my') ? 'My Tickets' : 'Tickets')

@section('content')

    <div class="container-fluid">
        @include('components.alert-success')

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">Filter Tickets</h3>

                <form method="GET" action="{{ request()->routeIs('tickets.my') ? route('tickets.my') : route('tickets.index') }}">

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <select name="project" class="form-select">
                                <option value="">All Projects</option>

                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" @selected(request('project') == $project->id)>
                                        {{ $project->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>

                                @foreach (App\Enums\TicketStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected(request('status') == $status->value)>
                                        {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <select name="priority" class="form-select">
                                <option value="">All Priorities</option>

                                @foreach (App\Enums\TicketPriority::cases() as $priority)
                                    <option value="{{ $priority->value }}" @selected(request('priority') == $priority->value)>
                                        {{ ucfirst($priority->value) }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <input type="number" name="assignee" value="{{ request('assignee') }}" placeholder="Assignee ID" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <input type="text"  name="search" value="{{ request('search') }}" placeholder="Search by title" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <button type="submit" class="btn-save w-100">
                                Apply Filters
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <h3 class="h5 fw-semibold mb-0">
                        {{ request()->routeIs('tickets.my') ? 'My Tickets List' : 'Tickets List' }}
                    </h3>

                    <div class="d-flex flex-wrap gap-2">

                        @if (request()->routeIs('tickets.my'))

                            <a href="{{ route('tickets.index') }}" class="btn-edit text-decoration-none">
                                All Tickets
                            </a>

                        @else
                            <a href="{{ route('tickets.my') }}" class="btn-edit text-decoration-none">
                                My Tickets
                            </a>

                        @endif

                        @can('create', App\Models\Ticket::class)
                            <a href="{{ route('tickets.create') }}" class="btn-save text-decoration-none">
                                Create Ticket
                            </a>
                        @endcan

                    </div>
                </div>

                @forelse ($tickets as $ticket)

                    <div class="border-bottom py-4">

                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">

                            <div class="flex-grow-1">

                                <h4 class="h5 fw-semibold">
                                    {{ $ticket->title }}
                                </h4>

                                <p class="text-secondary">
                                    {{ $ticket->description }}
                                </p>

                                <div class="small text-secondary">

                                    <p class="mb-1">
                                        Project: {{ $ticket->project->name }}
                                    </p>

                                    <p class="mb-1">
                                        Created by: {{ $ticket->creator->name }}
                                    </p>

                                    <p class="mb-1">
                                        Assigned to: {{ $ticket->assignee?->name ?? 'Unassigned' }}
                                    </p>

                                    <p class="mb-1">
                                        Category: {{ $ticket->category->value }}
                                    </p>

                                    <p class="mb-1">
                                        Priority: {{ $ticket->priority->value }}
                                    </p>

                                    <p class="mb-1">
                                        Status: {{ str_replace('_', ' ', $ticket->status->value) }}
                                    </p>

                                    <p class="mb-0">
                                        Due date: {{ $ticket->due_date?->toDateString() ?? 'Not set' }}
                                    </p>

                                </div>

                            </div>

                            <div class="d-flex flex-wrap gap-2 align-items-start">

                                @can('update', $ticket)
                                    @if ($ticket->status !== App\Enums\TicketStatus::CLOSED)
                                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn-edit text-decoration-none">
                                            Edit
                                        </a>
                                    @endif
                                @endcan

                                @can('view', $ticket)
                                    <a href="{{ route('comments.index', $ticket) }}" class="btn btn-secondary">
                                        Comments
                                    </a>
                                @endcan

                                @can('delete', $ticket)
                                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Are you sure you want to delete this ticket?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>

                                    </form>
                                @endcan

                            </div>
                        </div>

                        @can('updateStatus', $ticket)

                            <form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}" class="d-flex flex-wrap gap-2 align-items-center mt-4">

                                @csrf
                                @method('PATCH')

                                <select name="status" class="form-select w-auto">

                                    @if ($ticket->status === App\Enums\TicketStatus::CLOSED)

                                        <option value="{{ App\Enums\TicketStatus::OPEN->value }}">
                                            Open
                                        </option>

                                    @else

                                        @foreach (App\Enums\TicketStatus::cases() as $status)
                                            <option value="{{ $status->value }}" @selected($ticket->status === $status)>
                                                {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                                            </option>
                                        @endforeach

                                    @endif

                                </select>

                                <button type="submit" class="btn-save">
                                    Update Status
                                </button>

                            </form>

                        @endcan

                    </div>

                @empty

                    <div class="alert alert-secondary mb-0">
                        No tickets found.
                    </div>

                @endforelse

                <div class="mt-4">
                    {{ $tickets->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
