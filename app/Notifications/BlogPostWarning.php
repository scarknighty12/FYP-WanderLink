<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BlogPostWarning extends Notification
{
    use Queueable;

    protected string $blogTitle;
    protected string $reason;

    public function __construct(string $blogTitle, string $reason)
    {
        $this->blogTitle = $blogTitle;
        $this->reason = $reason;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'user_warning',
            'message' => "Blog post removed: {$this->reason}",
            'blog_title' => $this->blogTitle,

        ];
    }
}
