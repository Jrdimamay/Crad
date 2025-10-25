<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCode extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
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
            ->subject('Your Two-Factor Verification Code')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your 2FA verification code is:')
            ->line('👉 **' . $notifiable->two_factor_code . '**')
            ->line('This code will expire in 5 minutes.')
            ->line('If you did not attempt to login, please ignore this message.');
    }
}
