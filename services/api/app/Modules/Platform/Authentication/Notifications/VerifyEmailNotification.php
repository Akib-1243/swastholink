<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Notifications;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class VerifyEmailNotification extends Notification
{
    use Queueable;

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $expires = now()->addMinutes(60)->timestamp;
        $hash = sha1($notifiable->getEmailForVerification());
        $signature = hash_hmac('sha256', "{$notifiable->id}|{$hash}|{$expires}", (string) config('app.key'));
        $accountUrl = rtrim((string) config('app.account_url', 'http://localhost:3001'), '/');
        $url = "{$accountUrl}/verify-email?id={$notifiable->id}&hash={$hash}&expires={$expires}&signature={$signature}";

        return (new MailMessage)
            ->subject('Verify your SwasthoLink email address')
            ->line('Please confirm your email address to activate patient, professional, or organization enrollment.')
            ->action('Verify email address', $url)
            ->line('This verification link expires in 60 minutes.');
    }
}
