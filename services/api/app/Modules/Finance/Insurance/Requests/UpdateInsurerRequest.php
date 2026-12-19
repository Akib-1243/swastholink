<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a insurer that may be changed. Its workspace never changes. */
final class UpdateInsurerRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'organizationId' => ['sometimes', 'uuid', Rule::exists('organizations', 'id')],
            'insurerCode' => ['sometimes', 'string', 'max:64'],
            'claimsPhoneE164' => ['sometimes', 'nullable', 'string', 'max:16'],
            'websiteUrl' => ['sometimes', 'nullable', 'string', 'max:500', 'url:https'],
            'cashlessSupported' => ['sometimes', 'boolean'],
        ];
    }
}
