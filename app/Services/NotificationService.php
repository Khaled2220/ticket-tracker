<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    public function getUserNotifications(User $user)
    {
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