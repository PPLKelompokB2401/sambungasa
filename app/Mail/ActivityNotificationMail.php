<?php

namespace App\Mail;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ActivityNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Notification $notification;
    public User $recipient;
    public string $actionUrl;
    public string $categoryLabel;

    public function __construct(Notification $notification, User $recipient)
    {
        $this->notification = $notification;
        $this->recipient = $recipient;
        $this->actionUrl = $this->resolveActionUrl($notification->link);
        $this->categoryLabel = $this->resolveCategoryLabel($notification->type);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[SambungAsa] ' . $this->notification->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.activity-notification',
        );
    }

    private function resolveActionUrl(?string $link): string
    {
        if (empty($link)) {
            return url('/notifications');
        }

        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            return $link;
        }

        return url($link);
    }

    private function resolveCategoryLabel(?string $type): string
    {
        return match (true) {
            str_starts_with((string) $type, 'account_') || $type === 'user_registered' => 'Status Akun & Keanggotaan',
            str_starts_with((string) $type, 'school_') => 'Verifikasi Sekolah 3T',
            str_starts_with((string) $type, 'need_') => 'Daftar Kebutuhan Sekolah',
            str_starts_with((string) $type, 'bast_') => 'Berita Acara Serah Terima (BAST)',
            str_starts_with((string) $type, 'evidence_') => 'Dokumentasi & Bukti Penyaluran',
            str_starts_with((string) $type, 'pledge_') => 'Perkembangan Komitmen Bantuan',
            default => 'Pemberitahuan Sistem SambungAsa',
        };
    }
}
