<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The body of an accept or a decline.
 *
 * The version is the one the invitee read. A stale version is refused, so a
 * decision made against an old reading of the record is not applied over a
 * newer one.
 */
final class AnswerRelationshipInvitationRequest extends FormRequest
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
        ];
    }
}
