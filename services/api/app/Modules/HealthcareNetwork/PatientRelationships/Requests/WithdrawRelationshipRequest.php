<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The body of a withdrawal.
 *
 * The version is the one the patient read. It is optional, because a
 * relationship recorded before the invitation lifecycle existed is withdrawn
 * without one, but when it is sent it is enforced the same way an answer's
 * version is: a stale version is refused with 409.
 */
final class WithdrawRelationshipRequest extends FormRequest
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
            'version' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
