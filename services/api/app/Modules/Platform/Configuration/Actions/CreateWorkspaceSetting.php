<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Configuration\Models\WorkspaceSetting;
use App\Modules\Platform\Configuration\Requests\StoreWorkspaceSettingRequest;
use App\Modules\Platform\Workspaces\Models\Workspace;

/** Call inside a transaction. */
final class CreateWorkspaceSetting
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreWorkspaceSettingRequest $request): WorkspaceSetting
    {
        $workspaceId = (string) $request->validated('workspaceId');
        // Locking the workspace makes a repeated request see the first one.
        Workspace::query()->whereKey($workspaceId)->lockForUpdate()->firstOrFail();
        abort_if(WorkspaceSetting::query()->where('workspace_id', $workspaceId)->where('setting_key', $request->validated('settingKey'))->exists(),
            409, 'This setting already has a value. Change that one instead.');

        $setting = WorkspaceSetting::query()->create([
            'workspace_id' => $workspaceId,
            'setting_key' => $request->validated('settingKey'),
            'value' => $request->validated('value'),
        ]);
        $this->audit->record($request, 'workspace_setting.create', 'workspace_setting', $setting->id, workspaceId: $workspaceId);

        return $setting;
    }
}
