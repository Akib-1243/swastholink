<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SignClinicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
