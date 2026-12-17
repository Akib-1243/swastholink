<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Requests;

use App\Modules\PersonalHealth\FamilyHealth\Enums\FamilyRelationship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreFamilyMemberRequest extends FormRequest
{
    /** FamilyMemberService decides who may look. */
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
            'displayName' => ['required', 'string', 'max:120'],
            'relationshipType' => ['required', Rule::enum(FamilyRelationship::class)],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'isEmergencyContact' => ['sometimes', 'boolean'],
            'isEmergencyPrimary' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
