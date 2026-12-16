<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Requests;

use App\Modules\Platform\Configuration\Enums\WorkspaceSettingKey;
use App\Modules\Platform\Configuration\Policies\WorkspaceSettingPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class StoreWorkspaceSettingRequest extends FormRequest
{
    /** A malformed id is left to the rules, which answer 422. */
    public function authorize(): bool
    {
        $id = $this->input('workspaceId');

        return ! Str::isUuid($id) || app(WorkspaceSettingPolicy::class)->manage($this->user(), $id);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $key = $this->input('settingKey');

        return [
            'workspaceId' => ['required', 'uuid'],
            'settingKey' => ['required', Rule::enum(WorkspaceSettingKey::class)],
            'value' => (is_string($key) ? WorkspaceSettingKey::tryFrom($key)?->rules() : null) ?? ['required'],
        ];
    }
}
