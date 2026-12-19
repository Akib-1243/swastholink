<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a webhook subscription. */
final class StoreWebhookSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'connectionId' => ['required', 'uuid', Rule::exists('system_connections', 'id')],
            'eventType' => ['required', 'string', 'max:120'],
            'targetUrl' => ['required', 'string', 'max:500', 'url:https'],
        ];
    }
}
