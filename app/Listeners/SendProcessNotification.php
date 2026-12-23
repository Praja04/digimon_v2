<?php

namespace App\Listeners;

use App\Events\ProcessOutsideDisposition;
use App\Models\Notification;
use App\Models\User;
use App\Support\NotificationScope;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendProcessNotification
{
    /**
     * Handle the event.
     */
    public function handle(ProcessOutsideDisposition $event): void
    {
        $subDept = NotificationScope::normalizeSubDept($event->sub_dept ?? null);

        $users = User::whereIn('role', [1, 2])
            ->get()
            ->filter(fn(User $user) => NotificationScope::userMatchesSubDept($user, $subDept));

        if ($users->isEmpty()) {
            return;
        }

        $hasSubDeptColumn = NotificationScope::hasSubDeptColumn();

        foreach ($users as $user) {
            $payload = [
                'user_id' => $user->id,
                'production_batch_id' => $event->production_batch_id ?? null,
                'title' => $event->title,
                'process' => $event->process,
                'status_disposition' => $event->status_disposition,
                'message' => $event->message,
                'status' => 'unread',
                'redirect' => $event->redirect,
            ];

            if ($hasSubDeptColumn) {
                $payload['sub_dept'] = $subDept;
            }

            Notification::create($payload);
        }
    }
}
