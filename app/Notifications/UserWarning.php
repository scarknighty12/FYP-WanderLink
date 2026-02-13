<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UserWarning extends Notification implements ShouldQueue
{
    use Queueable;

    public string $reason;
    public ?int $reportId;

    public function __construct(string $reason, ?int $reportId = null)
    {
        $this->reason = $reason;
        $this->reportId = $reportId;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'user_warning',
            'message' => 'You have received a warning from the admin: ' . $this->reason,
            'warned_at' => now()->toDateTimeString(),

            'link' => null,
        ];
    }
}
