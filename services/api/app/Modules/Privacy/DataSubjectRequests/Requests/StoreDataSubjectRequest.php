<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Requests;

use App\Modules\Privacy\DataSubjectRequests\Enums\DataSubjectRequestType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The body for raising a data-subject request.
 *
 * `userId` is compared with the signed-in account, never stored. The owner is
 * always the session user.
 */
final class StoreDataSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'userId' => ['sometimes', 'nullable', 'integer'],
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'requestType' => ['required', 'string', Rule::enum(DataSubjectRequestType::class)],
            'note' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
