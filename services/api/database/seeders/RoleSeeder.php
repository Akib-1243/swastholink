<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Platform\Authorization\Models\Capability;
use App\Modules\Platform\Authorization\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $capabilities = [
            'ai.manage' => 'Manage synthetic AI governance',
            'role.manage' => 'Delegate platform roles',
            'organization.lifecycle' => 'Suspend and restore organizations and workspaces',
            'account.manage' => 'Suspend and restore accounts',
            'account.read' => 'Inspect the account directory',
            'catalog.manage' => 'Maintain shared reference lists such as specialties',
            'retention.manage' => 'Review how long records are kept',
            'support.manage' => 'Answer support tickets and contact messages',
            'admin.enter' => 'Enter the platform administration console',
            'verification.review' => 'Approve or reject verification requests',
            'verification.read.scoped' => 'Read verification requests within authorized scope',
            'audit.read.scoped' => 'Read platform audit events',
            'operations.read' => 'Read appointments and bookings across workspaces',
            'provider.enter' => 'Enter the provider clinical workspace',
            'audit.read.workspace' => 'Read governance events for this workspace',
            'workspace.read' => 'Read workspace metadata and overview',
            'workspace.manage' => 'Update workspace configuration',
            'organization.manage' => 'Manage organization profile and settings',
            'membership.read.self' => 'Read own workspace memberships',
            'membership.manage' => 'Manage workspace memberships and roles',
            'patient.self.access' => 'Access personal patient portal',
        ];

        /** @var array<string, Capability> $capModels */
        $capModels = [];
        foreach ($capabilities as $code => $description) {
            $capModels[$code] = Capability::query()->firstOrCreate(
                ['code' => $code],
                ['description' => $description],
            );
        }

        $roles = [
            'platform_admin' => [
                'name' => 'Platform Administrator',
                'scope' => 'platform',
                'capabilities' => ['ai.manage', 'role.manage', 'organization.lifecycle', 'account.manage', 'account.read', 'catalog.manage', 'retention.manage', 'support.manage', 'admin.enter', 'verification.review', 'verification.read.scoped', 'audit.read.scoped', 'operations.read'],
            ],
            'platform_reviewer' => [
                'name' => 'Verification Reviewer',
                'scope' => 'platform',
                'capabilities' => ['admin.enter', 'verification.review', 'verification.read.scoped'],
            ],
            'audit_reader' => [
                'name' => 'Audit Reader',
                'scope' => 'platform',
                'capabilities' => ['admin.enter', 'audit.read.scoped'],
            ],
            'patient_self' => [
                'name' => 'Patient',
                'scope' => 'platform',
                'capabilities' => ['patient.self.access'],
            ],
            'workspace_owner' => [
                'name' => 'Workspace Owner',
                'scope' => 'workspace',
                'capabilities' => ['audit.read.workspace', 'provider.enter', 'workspace.read', 'workspace.manage', 'organization.manage', 'membership.read.self', 'membership.manage'],
            ],
            'workspace_member' => [
                'name' => 'Workspace Member',
                'scope' => 'workspace',
                'capabilities' => ['provider.enter', 'workspace.read', 'membership.read.self'],
            ],
            'clinician' => [
                'name' => 'Clinician',
                'scope' => 'workspace',
                'capabilities' => ['provider.enter', 'workspace.read', 'membership.read.self'],
            ],
        ];

        foreach ($roles as $code => $def) {
            $role = Role::query()->firstOrCreate(
                ['code' => $code],
                ['name' => $def['name'], 'scope' => $def['scope']],
            );

            $capIds = array_map(
                static fn (string $capCode): string => $capModels[$capCode]->id,
                $def['capabilities'],
            );
            $role->capabilities()->sync($capIds);
        }
    }
}
