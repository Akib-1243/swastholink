<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Requests;

use App\Modules\SharedServices\Communication\Enums\CommunicationChannel;
use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreCommunicationPreferenceRequest extends FormRequest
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
            'category' => ['required', Rule::enum(NotificationCategory::class)],
            'channel' => ['required', Rule::enum(CommunicationChannel::class)],
            'enabled' => ['required', 'boolean'],
        ];
    }
}
