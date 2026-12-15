<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService)
    {
        //
    }

    public function index(Request $request): View
    {
        $notifications = $this->notificationService->getUserNotifications($request->user());

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, string $notificationId): RedirectResponse
    {
        $this->notificationService->markAsRead($request->user(), $notificationId);

        return back();
    }
}
