<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SubmitVerificationRequest extends FormRequest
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
            'subjectType' => ['required', 'string', 'in:professional,organization'],
            'subjectId' => ['required', 'string'],
            // Optional corrected credential; the rejected one is kept as history.
            'credential' => ['sometimes', 'array', 'prohibited_unless:subjectType,professional'],
            'credential.issuer' => ['required_with:credential', 'string', 'max:150'],
            'credential.credentialType' => ['required_with:credential', 'string', 'in:medical_license,nursing_license,pharmacy_license,specialty_board'],
            'credential.identifier' => ['required_with:credential', 'string', 'max:120'],
        ];
    }
}
