@extends('layouts.app')

@section('title', 'Comments')

@section('content')

    <div class="container-fluid">
        @include('components.alert-success')
        @include('components.validation-errors')

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold">
                    {{ $ticket->title }}
                </h3>

                <p class="text-secondary mb-0">
                    {{ $ticket->description }}
                </p>

            </div>

        </div>

        @can('create', [App\Models\Comment::class, $ticket])

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-body p-4">

                    <h3 class="h5 fw-semibold mb-4">
                        Add Comment
                    </h3>

                    <form method="POST" action="{{ route('comments.store', $ticket) }}">
                        @csrf

                        <div class="mb-3">

                            <textarea name="body" rows="4" class="form-control @error('body') is-invalid @enderror" placeholder="Write your comment..." required>{{ old('body') }}</textarea>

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
                </div>
            </div>

        @endcan

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">
                    Comments
                </h3>

                @forelse ($comments as $comment)

                    <div class="border-bottom py-4">

                        <div class="d-flex justify-content-between align-items-start gap-3">

                            <div class="flex-grow-1">

                                <p class="fw-semibold mb-1">
                                    {{ $comment->user->name }}
                                </p>

                                <p class="text-body mb-2">
                                    {{ $comment->body }}
                                </p>

                                <p class="small text-secondary mb-0">
                                    {{ $comment->created_at->format('Y-m-d H:i') }}
                                </p>

                            </div>

                            @can('delete', $comment)

                                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Are you sure you want to delete this comment?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Delete
                                    </button>

                                </form>

                            @endcan

                        </div>
                    </div>

                @empty

                    <div class="alert alert-secondary mb-0">
                        No comments yet.
                    </div>
                @endforelse

            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('tickets.index') }}" class="btn-edit text-decoration-none">
                Back to Tickets
            </a>
        </div>
    </div>

@endsection
