<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Notifications;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Tells someone about a security-relevant change. Never put private details in it.
 */
class SecurityAlertNotification extends Notification
{
    public function __construct(public readonly string $subject, public readonly string $message) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject($this->subject)->line($this->message)
            ->action('Review your security settings', rtrim((string) config('app.account_url'), '/').'/security/sessions')
            ->line('If you did not expect this, change your password.');
    }

    /**
     * Send once the change is saved and the response is out, so a slow or broken
     * mail server cannot delay or undo the change, or reveal that an account exists.
     */
    public function deliverTo(User ...$users): void
    {
        if (! config('mail.delivery_enabled')) {
            return;
        }
        DB::afterCommit(function () use ($users): void {
            defer(function () use ($users): void {
                foreach ($users as $user) {
                    try {
                        $user->notify($this);
                    } catch (Throwable) {
                        Log::warning('security_alert.delivery_failed');
                    }
                }
            })->always();
        });
    }
}
