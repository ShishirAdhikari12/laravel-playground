<?php

namespace App\Services;

use App\Contracts\NotificationService;

class EmailNotificationService implements NotificationService
{
    public function send(string $message): string
    {
        return "Email is sent: {$message}";
    }
}
