<?php

namespace App\Http\Controllers;

use App\Models\UserNotificationSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        $unreadCount = Auth::user()->unreadNotifications()->count();
        
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(string $id): JsonResponse
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead(): JsonResponse
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }

    public function settings(): View
    {
        $settings = Auth::user()->notificationSettings ?: new UserNotificationSettings([
            'email_task_assigned' => true,
            'email_task_due_reminder' => true,
            'email_task_overdue' => true,
            'email_task_status_changed' => false,
            'database_notifications' => true,
        ]);

        return view('notifications.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_task_assigned' => 'boolean',
            'email_task_due_reminder' => 'boolean',
            'email_task_overdue' => 'boolean',
            'email_task_status_changed' => 'boolean',
            'database_notifications' => 'boolean',
        ]);

        UserNotificationSettings::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('notifications.settings')
            ->with('status', '通知設定を更新しました。');
    }

    public function getUnreadCount(): JsonResponse
    {
        $count = Auth::user()->unreadNotifications()->count();
        
        return response()->json(['count' => $count]);
    }
}
