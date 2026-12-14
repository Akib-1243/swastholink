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
        ];
    }
}
