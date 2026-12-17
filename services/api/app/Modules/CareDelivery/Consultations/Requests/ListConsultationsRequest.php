<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Requests;

use App\Modules\CareDelivery\Consultations\Enums\ConsultationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ListConsultationsRequest extends FormRequest
{
    /** ConsultationScope decides who may look. */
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
            'status' => ['sometimes', 'nullable', Rule::enum(ConsultationStatus::class)],
        ];
    }
}
