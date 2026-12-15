<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index()
    {
        $notifications = $this->notificationService->getUserNotifications(auth()->id());
        $unreadCount = $this->notificationService->getUnreadCount(auth()->id());

        return view('User.notifications', compact('notifications', 'unreadCount'));
    }

    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id, auth()->id());
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        $this->notificationService->markAllAsRead(auth()->id());
        return back()->with('success', 'All notifications marked as read.');
    }
}
