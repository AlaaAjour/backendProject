<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    //send notification to user

    public static function send(
        int $userId,
        string $title,
        string $body
    ): void {

        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $body,
            'is_read' => false,
        ]);
    }
}
