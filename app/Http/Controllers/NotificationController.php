<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Support\NotificationScope;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $allowedSubDepts = NotificationScope::userSubDepts($user);

        $query = Notification::with('productionBatch')
            ->where('user_id', $user->id);

        if (NotificationScope::hasSubDeptColumn()) {
            $query->where(function ($q) use ($allowedSubDepts) {
                $q->whereIn('sub_dept', $allowedSubDepts)
                    ->orWhereNull('sub_dept');
            });
        }

        $notifications = $query
            ->orderByRaw("FIELD(status, 'unread', 'read')")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.notifications.index', compact('notifications'));
    }

    public function unreadNotifications()
    {
        $user = auth()->user();
        $userId = $user?->id;

        if (!$userId) {
            return response()->json(['error' => 'User ID tidak ditemukan di session'], 401);
        }

        $allowedSubDepts = NotificationScope::userSubDepts($user);
        $selectCols = ['id', 'title', 'status_disposition', 'created_at', 'redirect', 'process', 'status'];
        if (NotificationScope::hasSubDeptColumn()) {
            $selectCols[] = 'sub_dept';
        }

        $allUnread = Notification::where('user_id', $userId)
            ->where('status', 'unread')
            ->select($selectCols)
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function (Notification $item) use ($allowedSubDepts) {
                return in_array(NotificationScope::inferFromNotification($item), $allowedSubDepts, true);
            })
            ->values();

        return response()->json([
            'count' => $allUnread->count(),
            'items' => $allUnread->take(20)->values(),
        ]);
    }

    public function markAllAsRead()
    {
        $userId = auth()->user()->id;

        if (!$userId) {
            return response()->json(['error' => 'User ID tidak ditemukan di session'], 401);
        }

        Notification::where('user_id', $userId)
            ->where('status', 'unread')
            ->update(['status' => 'read']);

        return response()->json(['success' => true]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::find($id);

        if (!$notification) {
            return response()->json(['error' => 'Notifikasi tidak ditemukan'], 404);
        }

        $notification->status = 'read';
        $notification->save();

        $redirectUrl = $this->getRedirectUrl($notification);

        return response()->json([
            'message' => 'Notifikasi sudah dibaca',
            'redirect_url' => $redirectUrl
        ]);
    }

    private function getRedirectUrl($notification)
    {
        $process = $notification->process;

        $routeMap = [
            'Pelarutan 1' => $notification->redirect,
            'Pelarutan 2' => $notification->redirect,
            'Blending Awal' => $notification->redirect,
            'Monitoring Turun Blending' => $notification->redirect,
            'Monitoring Pasteurisasi' => $notification->redirect,
            'Monitoring Storage Kimia' => $notification->redirect,
            'Monitoring Daily Tank Kimia' => $notification->redirect,
            'Monitoring On Going - Kimia' => $notification->redirect,
            'Monitoring On Going Mikro' => $notification->redirect,

        ];

        return $routeMap[$process] ?? route('notifications.index');
    }
}
