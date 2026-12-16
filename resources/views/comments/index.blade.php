@extends('layouts.app')

@section('title', 'Comments')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Comments
            </h2>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @include('components.alert-success')

            <div class="bg-white p-6 rounded shadow mb-6">
                <h3 class="text-lg font-semibold">
                    {{ $ticket->title }}
                </h3>

                <p class="text-gray-600 mt-2">
                    {{ $ticket->description }}
                </p>
            </div>

            @can('create', [App\Models\Comment::class, $ticket])

                <div class="bg-white p-6 rounded shadow mb-6">
                    <h3 class="text-lg font-semibold mb-4">Add Comment</h3>

                    <form method="POST" action="{{ route('comments.store', $ticket) }}">
                        @csrf

                        <div class="mb-4">
                            <textarea name="body" rows="4" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Write your comment..." required>{{ old('body') }}</textarea>

                            @error('body')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-save">
                            Add Comment
                        </button>
                    </form>
                </div>
            @endcan    

            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-4">Comments</h3>

                @forelse ($comments as $comment)
                    <div class="border-b py-4 last:border-0">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <p class="font-semibold">
                                    {{ $comment->user->name }}
                                </p>

                                <p class="text-gray-700 mt-2">
                                    {{ $comment->body }}
                                </p>

                                <p class="text-sm text-gray-500 mt-2">
                                    {{ $comment->created_at->format('Y-m-d H:i') }}
                                </p>
                            </div>

                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this comment?')" class="btn-delete  hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No comments yet.</p>
                @endforelse
            </div>

            <div class="mt-6">
                <a href="{{ route('tickets.index') }}" class="inline-block bg-[#000080] hover:bg-[#000066] text-white px-4 py-2 rounded-md">
                    Back to Tickets
            </a>
            </div>

        </div>
    </div> 

@endsection
