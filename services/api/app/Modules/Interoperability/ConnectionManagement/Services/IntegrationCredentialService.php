<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Services;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\Interoperability\ConnectionManagement\Enums\ConnectionState;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\ExternalSystems\Enums\IntegrationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/** The secret an external system signs in with. Only its digest is kept. */
final class IntegrationCredentialService
{
    public function __construct(private ProviderWorkspaceQuery $workspaces) {}

    /**
     * @return array{string, string} The secret, to be shown once, and its digest.
     */
    public function issue(): array
    {
        $secret = Str::random(64);

        return [$secret, hash('sha256', $secret)];
    }

    /** Null unless the secret belongs to an active connection of an active system and an approved workspace. */
    public function connectionFor(?string $secret): ?IntegrationConnection
    {
        if ($secret === null || $secret === '') {
            return null;
        }

        return $this->working()->where('credential_hash', hash('sha256', $secret))->first();
    }

    public function works(IntegrationConnection $connection): bool
    {
        return $this->working()->whereKey($connection->id)->exists();
    }

    /**
     * @return Builder<IntegrationConnection>
     */
    private function working(): Builder
    {
        return IntegrationConnection::query()->with('system')->where('status', ConnectionState::Active)
            ->whereHas('system', fn ($q) => $q->where('status', IntegrationStatus::Active))
            ->whereIn('workspace_id', $this->workspaces->reviewed()->select('id'));
    }
}
