<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailOtpNotification extends Notification
{
    use Queueable;

    public function __construct(public string $otpCode)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode OTP Verifikasi Email - SkillConnect')
            ->greeting('Halo, ' . ($notifiable->name ?? 'Pengguna') . '!')
            ->line('Gunakan kode OTP berikut untuk memverifikasi alamat email akun SkillConnect Anda:')
            ->line('**Kode OTP: ' . $this->otpCode . '**')
            ->line('Kode OTP ini berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.')
            ->salutation('Salam hangat, Tim SkillConnect');
    }
}
