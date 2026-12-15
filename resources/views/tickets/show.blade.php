@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket Details
            </h2>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('components.alert-success')

            <div class="bg-white p-6 shadow-sm rounded-lg space-y-4">

                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">
                        {{ $ticket->title }}
                    </h3>

                    <span class="px-3 py-1 rounded bg-gray-100 text-gray-700">
                        {{ str($ticket->status->value)->replace('_', ' ')->title() }}
                    </span>
                </div>

                <p class="text-gray-600">
                    {{ $ticket->description }}
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
                    <div>
                        <span class="font-semibold">Project:</span>
                        {{ $ticket->project->name }}
                    </div>

                    <div>
                        <span class="font-semibold">Category:</span>
                        {{ ucfirst($ticket->category->value) }}
                    </div>

                    <div>
                        <span class="font-semibold">Priority:</span>
                        {{ ucfirst($ticket->priority->value) }}
                    </div>

                    <div>
                        <span class="font-semibold">Due Date:</span>
                        {{ $ticket->due_date?->format('Y-m-d') ?? 'Not specified' }}
                    </div>

                    <div>
                        <span class="font-semibold">Created By:</span>
                        {{ $ticket->creator->name }}
                    </div>

                    <div>
                        <span class="font-semibold">Assigned To:</span>
                        {{ $ticket->assignee?->name ?? 'Unassigned' }}
                    </div>
                </div>

                
                @if ($ticket->status->value === 'closed')
                    <p class="text-yellow-700">
                        This ticket is closed and read-only until reopened.
                    </p>
                @endif
                

                <a href="{{ route('tickets.index') }}" class="inline-block text-gray-700 hover:underline">
                    Back to Tickets
                </a>
            </div>

            <div class="bg-white p-6 shadow-sm rounded-lg space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">
                    Comments
                </h3>

                @can('create', [App\Models\Comment::class, $ticket])
                    <form method="POST" action="{{ route('comments.store', $ticket) }}" class="space-y-3">
                        @csrf

                        <div>
                            <x-input-label for="body" value="Add Comment" />

                            <textarea id="body" name="body" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('body') }}</textarea>

                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        <x-primary-button>
                            Add Comment
                        </x-primary-button>
                    </form>
                @endcan

                <div class="space-y-4">
                    @forelse ($ticket->comments as $comment)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold">
                                        {{ $comment->user->name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ $comment->created_at->format('Y-m-d H:i') }}
                                    </p>
                                </div>

                                @can('delete', $comment)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>

                            <p class="mt-3 text-gray-700">
                                {{ $comment->body }}
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500">
                            No comments yet.
                        </p>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('tickets.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                Back to Tickets
            </a>
        </div>
    </div>

@endsection
