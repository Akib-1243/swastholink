<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a active response. */
final class StoreActiveResponseRequest extends FormRequest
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
            'requestId' => ['required', 'uuid', Rule::exists('response_requests', 'id')],
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'acceptedAt' => ['required', ...Timestamp::RULES],
        ];
    }
}
