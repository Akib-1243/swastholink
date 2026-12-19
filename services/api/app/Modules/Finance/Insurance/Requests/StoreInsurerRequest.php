<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a insurer. */
final class StoreInsurerRequest extends FormRequest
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
            'organizationId' => ['required', 'uuid', Rule::exists('organizations', 'id')],
            'insurerCode' => ['required', 'string', 'max:64'],
            'claimsPhoneE164' => ['sometimes', 'nullable', 'string', 'max:16'],
            'websiteUrl' => ['sometimes', 'nullable', 'string', 'max:500', 'url:https'],
            'cashlessSupported' => ['sometimes', 'boolean'],
        ];
    }
}
