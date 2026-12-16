<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ChangeCarePlanStatusRequest extends FormRequest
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
        return ['version' => ['required', 'integer', 'min:1']];
    }
}
