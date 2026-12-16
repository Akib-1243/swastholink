<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ChangeReferralStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'version' => ['required', 'integer', 'min:1'],
            // The visit the recipient has booked for this referral.
            'appointmentId' => $this->is('*/accept') ? ['sometimes', 'nullable', 'uuid'] : ['prohibited'],
        ];
    }
}
