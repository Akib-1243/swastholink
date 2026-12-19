<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Actions;

use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use Illuminate\Support\Str;

/**
 * Makes the secret deliveries are signed with. It is stored encrypted and
 * handed out once, in the answer that made it; nothing reads it back later.
 */
final class RotateWebhookSecret
{
    public function newSecret(): string
    {
        return 'whsec_'.Str::random(48);
    }

    /** Replaces the secret; the old one stops working at once. Returns the new one. */
    public function handle(WebhookSubscription $subscription, int $version): string
    {
        $secret = $this->newSecret();
        $subscription->changeAtVersion($version, ['secret_encrypted' => $secret, 'secret_rotated_at' => now()]);

        return $secret;
    }
}
