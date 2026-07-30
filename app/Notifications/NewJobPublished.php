<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Job;

class NewJobPublished extends Notification
{
    use Queueable;

    public $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('📢 Info Lowongan Kerja Baru - BKK SMKS PGRI 2 KOTA BARU')
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Ada info lowongan pekerjaan terbaru yang baru saja diterbitkan di BKK SMKS PGRI 2 Kota Baru:')
            ->line('📌 **Posisi:** ' . $this->job->title)
            ->line('🏢 **Perusahaan:** ' . $this->job->company_name)
            ->line('💼 **Tipe:** ' . $this->job->type)
            ->action('Lihat & Lamar Lowongan', url('/'))
            ->line('Segera ajukan lamaran Anda sebelum lowongan ditutup!')
            ->salutation('Salam hangat, BKK SMKS PGRI 2 KOTA BARU');
    }
}