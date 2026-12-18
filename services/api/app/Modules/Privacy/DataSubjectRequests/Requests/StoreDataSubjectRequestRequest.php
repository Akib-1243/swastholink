<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Requests;

use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreDataSubjectRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'userId' => ['prohibited'],
            'requestType' => ['required', Rule::enum(DataRequestType::class)],
            'patientId' => ['sometimes', 'nullable', 'uuid', Rule::exists('patients', 'id')->where('user_id', $this->user()?->getKey())],
            'details' => ['required_if:requestType,correction', 'nullable', 'string', 'max:4000'],
        ];
    }
}
