<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Requests;

use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;

final class StoreShareLinkRequest extends FormRequest
{
    /** CreateShareLink looks for the consent among the user's own. */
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
            'consentId' => ['required', 'uuid'],
            'recordIds' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'recordIds.*' => ['uuid', 'distinct:ignore_case'],
            'expiresAt' => ['required', ...Timestamp::RULES, 'after:now'],
        ];
    }

    public function actor(): User
    {
        /** @var User */
        return $this->user();
    }
}
