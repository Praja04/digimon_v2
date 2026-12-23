<?php

namespace App\Events;

use App\Support\NotificationScope;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProcessOutsideDisposition implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $title;
    public $process;
    public $status_disposition;
    public $production_batch_id;
    public $message;
    public $redirect;
    public string $sub_dept;

    public function __construct(
        $title = null,
        $production_batch_id = null,
        $process = null,
        $status_disposition = null,
        $message = null,
        $redirect = null,
        ?string $sub_dept = null
    ) {
        $this->title = $title;
        $this->production_batch_id = $production_batch_id;
        $this->process = $process;
        $this->status_disposition = $status_disposition;
        $this->message = $message;
        $this->redirect = $redirect;
        $this->sub_dept = NotificationScope::normalizeSubDept($sub_dept);
    }

    public function broadcastOn()
    {
        return new Channel('disposition-channel.' . $this->sub_dept);
    }

    public function broadcastAs()
    {
        return 'ProcessOutsideDisposition';
    }
}
