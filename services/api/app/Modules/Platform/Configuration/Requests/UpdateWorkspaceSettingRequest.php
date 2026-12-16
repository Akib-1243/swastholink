<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Requests;

use App\Modules\Platform\Configuration\Actions\UpdateWorkspaceSetting;
use Illuminate\Foundation\Http\FormRequest;

/** The value itself is checked in UpdateWorkspaceSetting, where the key is known. */
final class UpdateWorkspaceSettingRequest extends FormRequest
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
            'value' => ['required'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
