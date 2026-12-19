<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use Illuminate\Support\Carbon;

/**
 * Creates a webhook subscription. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateWebhookSubscription
{
    public function __construct(private RotateWebhookSecret $secrets) {}

    /** Field of the body => column. */
    private const array FIELDS = [
        'connectionId' => 'connection_id',
        'eventType' => 'event_type',
        'targetUrl' => 'target_url',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = [];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): WebhookSubscription
    {
        $record = new WebhookSubscription($this->columns($input));
        $record->secret_encrypted = $this->secrets->newSecret();
        $record->save();

        return $record;
    }
}
