<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * OTP Notification — sends a 6-digit OTP via email.
 */
class OtpNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $otp
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Creatix ERP — Your OTP Code')
            ->greeting('Hello, ' . $notifiable->name . '!')
            ->line('Your One-Time Password (OTP) for Creatix ERP is:')
            ->line('**' . $this->otp . '**')
            ->line('This OTP is valid for **10 minutes** only.')
            ->line('If you did not request this, please ignore this email.')
            ->salutation('Team Creatix ERP');
    }
}
