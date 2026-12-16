<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Configuration\Models\WorkspaceSetting;
use App\Modules\Platform\Configuration\Requests\UpdateWorkspaceSettingRequest;

/** Call inside a transaction. */
final class UpdateWorkspaceSetting
{
    public function __construct(private AuditService $audit) {}

    public function handle(UpdateWorkspaceSettingRequest $request, WorkspaceSetting $setting): void
    {
        $value = $request->validate(['value' => $setting->setting_key->rules()])['value'];
        $setting->changeAtVersion($request->integer('version'), ['value' => $value]);
        $this->audit->record($request, 'workspace_setting.update', 'workspace_setting', $setting->id, workspaceId: $setting->workspace_id);
    }
}
