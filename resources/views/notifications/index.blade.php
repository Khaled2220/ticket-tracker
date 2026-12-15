@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Notifications
            </h2>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-6">
                    Your Notifications
                </h3>

                @forelse ($notifications as $notification)
                    <div class="border-b border-gray-200 py-4 last:border-0 {{ $notification->read_at ? 'bg-white' : 'bg-gray-50' }}">
                        <div class="flex justify-between items-start gap-4">

                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ data_get($notification->data, 'title', 'Notification') }}
                                </p>

                                <p class="text-gray-600 mt-1">
                                    {{ data_get($notification->data, 'message', 'You have a new notification.') }}
                                </p>

                                @if (data_get($notification->data, 'ticket_title'))
                                    <p class="text-sm text-gray-500 mt-2">
                                        Ticket: {{ data_get($notification->data, 'ticket_title') }}
                                    </p>
                                @endif

                                <p class="text-sm text-gray-400 mt-2">
                                    {{ $notification->created_at->format('Y-m-d H:i') }}
                                </p>
                            </div>

                            <div class="flex flex-col items-end gap-2">
                                <span class="text-sm px-3 py-1 rounded-full {{ $notification->read_at ? 'bg-gray-100 text-gray-600' : 'bg-green-100 text-green-700' }}">
                                    {{ $notification->read_at ? 'Read' : 'Unread' }}
                                </span>

                                @if (! $notification->read_at)
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="text-sm text-green-700 hover:underline">
                                            Mark as Read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-gray-500">
                            You have no notifications.
                        </p>
                    </div>
                @endforelse

                <div class="mt-6">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
