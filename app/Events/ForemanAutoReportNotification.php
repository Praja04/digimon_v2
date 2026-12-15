<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ForemanAutoReportNotification implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $title;
    public string $message;
    public ?int $production_batch_id;
    public ?string $reported_hour;
    public ?string $redirect;

    public function __construct(
        string $title,
        string $message,
        ?int $production_batch_id = null,
        ?string $reported_hour = null,
        ?string $redirect = null
    ) {
        $this->title = $title;
        $this->message = $message;
        $this->production_batch_id = $production_batch_id;
        $this->reported_hour = $reported_hour;
        $this->redirect = $redirect;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('foreman-notifications'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ForemanAutoReport';
    }
}
