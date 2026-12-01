<?php

namespace App\Services;

use App\Models\SystemNotification;
use App\Models\User;

class NotificationService
{
    public static function notify(
        User|int $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $actionUrl = null
    ): SystemNotification {
        $userId = $user instanceof User ? $user->id : $user;

        return SystemNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'action_url' => $actionUrl,
        ]);
    }
}
