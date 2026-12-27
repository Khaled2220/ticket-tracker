@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')

    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-semibold mb-0">
                Ticket Details
            </h2>
        </div>

        @include('components.alert-success')
        @include('components.validation-errors')

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

                    <h3 class="h4 fw-semibold mb-0">
                        {{ $ticket->title }}
                    </h3>

                    <span class="badge bg-secondary fs-6">
                        {{ str($ticket->status->value)->replace('_', ' ')->title() }}
                    </span>

                </div>

                <p class="text-secondary mb-4">
                    {{ $ticket->description }}
                </p>

                <hr>

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Project:</span>
                        {{ $ticket->project->name }}
                    </div>

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Category:</span>
                        {{ ucfirst($ticket->category->value) }}
                    </div>

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Priority:</span>
                        {{ ucfirst($ticket->priority->value) }}
                    </div>

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Due Date:</span>
                        {{ $ticket->due_date?->format('Y-m-d') ?? 'Not specified' }}
                    </div>

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Created By:</span>
                        {{ $ticket->creator->name }}
                    </div>

                    <div class="col-12 col-md-6">
                        <span class="fw-semibold">Assigned To:</span>
                        {{ $ticket->assignee?->name ?? 'Unassigned' }}
                    </div>

                </div>

                @if ($ticket->status->value === 'closed')
                    <div class="alert alert-warning mt-4 mb-0">
                        This ticket is closed and read-only until reopened.
                    </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('tickets.index') }}" class="btn-edit text-decoration-none">
                        Back to Tickets
                    </a>
                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">
                    Comments
                </h3>

                @can('create', [App\Models\Comment::class, $ticket])

                    <form method="POST" action="{{ route('comments.store', $ticket) }}" class="mb-4">

                        @csrf

                        <div class="mb-3">

                            <label for="body" class="form-label">
                                Add Comment
                            </label>

                            <textarea id="body" name="body" rows="3" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>

                            @error('body')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <button type="submit" class="btn-save">
                            Add Comment
                        </button>

                    </form>
                    <hr>

                @endcan

                <div class="d-flex flex-column gap-3">

                    @forelse ($ticket->comments as $comment)

                        <div class="border rounded p-3">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                                <p class="fw-semibold mb-0">
                                    {{ $comment->user->name }}
                                </p>

                                <p class="small text-secondary mb-0">
                                    {{ $comment->created_at->format('Y-m-d H:i') }}
                                </p>

                                @can('delete', $comment)

                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                @endcan

                            </div>

                            <p class="mt-3 mb-0">
                                {{ $comment->body }}
                            </p>

                        </div>

                    @empty

                        <p class="text-secondary mb-0">
                            No comments yet.
                        </p>

                    @endforelse

                </div>
            </div>
        </div>

        <a href="{{ route('tickets.index') }}" class="btn-edit text-decoration-none">
            Back 
        </a>
    </div>

@endsection
