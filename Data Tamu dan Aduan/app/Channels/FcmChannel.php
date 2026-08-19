<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use App\Services\FcmService;

class FcmChannel
{
    /**
     * Send the given notification via FCM Push Notification.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (empty($notifiable->fcm_token)) {
            return;
        }

        $data = method_exists($notification, 'toArray') ? $notification->toArray($notifiable) : [];
        $title = $data['title'] ?? 'Notifikasi BKPSDM';
        $body = $data['message'] ?? ($data['body'] ?? 'Ada pembaruan data sistem.');

        FcmService::sendPushNotification($notifiable->fcm_token, $title, $body, $data);
    }
}
