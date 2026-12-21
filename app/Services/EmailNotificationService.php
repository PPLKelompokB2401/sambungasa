<?php

namespace App\Services;

use App\Mail\ActivityNotificationMail;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailNotificationService
{
    /**
     * Send an automatic email notification corresponding to a platform Notification record.
     */
    public function sendForNotification(Notification $notification): void
    {
        $recipient = $notification->relationLoaded('user')
            ? $notification->user
            : $notification->user()->first();

        if (!$recipient || empty($recipient->email)) {
            return;
        }

        try {
            // Dispatch email via configured Laravel Mailer without blocking main request flow
            Mail::to($recipient->email)->send(new ActivityNotificationMail($notification, $recipient));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi otomatis.', [
                'notification_id' => $notification->id,
                'recipient_email' => $recipient->email,
                'type' => $notification->type,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
