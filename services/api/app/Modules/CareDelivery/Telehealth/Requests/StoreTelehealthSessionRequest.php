<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Requests;

use App\Modules\CareDelivery\Telehealth\Enums\TelehealthProvider;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreTelehealthSessionRequest extends FormRequest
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
            'consultationId' => ['required', 'uuid'],
            'providerKey' => ['required', Rule::enum(TelehealthProvider::class)],
            'startsAt' => ['sometimes', 'nullable', 'date'],
            'recordingAllowed' => ['prohibited'],
        ];
    }
}
