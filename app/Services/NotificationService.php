<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\User;

class NotificationService
{
    public function getUserNotifications(Request $request): LengthAwarePaginator
    {
        $user = $request->user();
        
        return $user->notifications()
            ->latest()
            ->paginate(10);
    }

    public function markAsRead(User $user, string $notificationId): void
    {
        $notification = $user->unreadNotifications()->findOrFail($notificationId);

        $notification->markAsRead();
    }
}