<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A caller says which version of the report they read. */
final class DecideReviewReportRequest extends FormRequest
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
        ];
    }
}
