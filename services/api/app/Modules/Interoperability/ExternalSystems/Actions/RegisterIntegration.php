<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Actions;

use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class RegisterIntegration
{
    /**
     * @param  array{workspaceId: string, name: string, systemKey: string, adapterType: string}  $data
     */
    public function handle(array $data): ExternalSystem
    {
        if (ExternalSystem::query()->where('workspace_id', $data['workspaceId'])->where('system_key', $data['systemKey'])->exists()) {
            throw ValidationException::withMessages(['systemKey' => ['This workspace already uses this key.']]);
        }

        return ExternalSystem::query()->create(['workspace_id' => $data['workspaceId'], 'name' => $data['name'],
            'system_key' => $data['systemKey'], 'adapter_type' => $data['adapterType']]);
    }
}
