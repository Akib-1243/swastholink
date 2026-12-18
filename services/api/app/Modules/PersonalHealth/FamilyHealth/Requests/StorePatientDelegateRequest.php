<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Requests;

use App\Modules\PersonalHealth\FamilyHealth\Enums\FamilyRelationship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StorePatientDelegateRequest extends FormRequest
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
            'familyMemberId' => ['required', 'uuid'],
            // `delegate_user_id` is a foreign id to `users`, so it is an integer.
            'delegateUserId' => ['nullable', 'integer', 'exists:users,id'],
            'relationshipType' => ['required', Rule::enum(FamilyRelationship::class)],
            'validFrom' => ['required', 'date'],
            'validUntil' => ['nullable', 'date', 'after_or_equal:validFrom'],
        ];
    }
}
