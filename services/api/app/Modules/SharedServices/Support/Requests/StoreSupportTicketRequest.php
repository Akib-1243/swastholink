<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Requests;

use App\Modules\SharedServices\Support\Enums\SupportCategory;
use App\Modules\SharedServices\Support\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreSupportTicketRequest extends FormRequest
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
            'category' => ['required', Rule::enum(SupportCategory::class)],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:4000'],
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'priority' => ['sometimes', Rule::enum(TicketPriority::class)],
        ];
    }
}
