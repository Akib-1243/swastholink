<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a integration ingress event. */
final class StoreIntegrationIngressEventRequest extends FormRequest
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
            'connectionId' => ['sometimes', 'nullable', 'uuid', Rule::exists('system_connections', 'id')],
            'correlationId' => ['required', 'uuid'],
            'outcome' => ['required', 'string', 'max:16', Rule::in(['accepted', 'rejected', 'rate_limited'])],
            'errorCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
