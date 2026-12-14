<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification as Notifications;
use Throwable;

final class ActionLink extends Notification
{
    public function __construct(public readonly string $purpose, public readonly string $token) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->purpose === 'invitation' ? 'Accept workspace invitation' : 'Confirm new email';
        $url = rtrim(config('app.account_url'), '/').'/confirm-action#'.$this->purpose.'='.$this->token;

        return (new MailMessage)->subject($title)->line('Sign in with your existing SwasthoLink account to continue.')
            ->action($title, $url)->line('If you did not expect this message, ignore it.');
    }

    public function deliver(string $email): void
    {
        abort_unless(config('mail.delivery_enabled'), 503);
        DB::afterCommit(function () use ($email): void {
            try {
                Notifications::route('mail', $email)->notify($this);
            } catch (Throwable) {
                Log::warning('account.delivery_failed', ['purpose' => $this->purpose]);
                abort(503);
            }
        });
    }
}
