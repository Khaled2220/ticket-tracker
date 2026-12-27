@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

    <div class="container-fluid">
        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                <h3 class="h5 fw-semibold mb-4">
                    My Notifications
                </h3>

                @forelse ($notifications as $notification)

                    <div class="border-bottom py-4 px-3 {{ $notification->read_at ? 'bg-white' : 'bg-light' }}">

                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">

                            <div class="flex-grow-1">

                                <p class="fw-semibold mb-1">
                                    {{ data_get($notification->data, 'title', 'Notification') }}
                                </p>

                                <p class="text-secondary mb-2">
                                    {{ data_get($notification->data, 'message', 'You have a new notification.') }}
                                </p>

                                @if (data_get($notification->data, 'ticket_title'))
                                    <p class="small text-secondary mb-2">
                                        Ticket: {{ data_get($notification->data, 'ticket_title') }}
                                    </p>
                                @endif

                                <p class="small text-secondary mb-0">
                                    {{ $notification->created_at->format('Y-m-d H:i') }}
                                </p>

                            </div>

                            <div class="d-flex flex-column align-items-start align-items-md-end gap-2">

                                <span class="badge rounded-pill {{ $notification->read_at ? 'bg-secondary' : 'bg-success' }}">
                                    {{ $notification->read_at ? 'Read' : 'Unread' }}
                                </span>

                                @if (! $notification->read_at)

                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-edit">
                                            Mark as Read
                                        </button>

                                    </form>

                                @endif

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="alert alert-secondary text-center mb-0">
                        You have no notifications.
                    </div>

                @endforelse

                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
