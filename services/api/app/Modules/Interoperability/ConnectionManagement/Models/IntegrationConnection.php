<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Models;

use App\Modules\Interoperability\ConnectionManagement\Enums\ConnectionState;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * The door one external system uses to send data to one workspace.
 *
 * @property string $id
 * @property string $external_system_id
 * @property string $workspace_id
 * @property string|null $credential_hash
 * @property ConnectionState $status
 * @property string $allowed_direction
 * @property Carbon|null $activated_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 */
final class IntegrationConnection extends Model
{
    use HasUuids;

    protected $table = 'system_connections';

    protected $fillable = ['external_system_id', 'workspace_id', 'credential_hash', 'status', 'allowed_direction', 'activated_at', 'revoked_at'];

    protected $hidden = ['credential_hash'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ConnectionState::class, 'activated_at' => 'datetime', 'revoked_at' => 'datetime'];
    }

    /**
     * @param  Builder<IntegrationConnection>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->where('status', '!=', ConnectionState::Revoked);
    }

    /** Locks the row and reads it again, so two changes cannot both succeed. */
    public function lockFresh(): void
    {
        $this->newQuery()->whereKey($this->id)->lockForUpdate()->sole();
        $this->refresh();
    }

    /**
     * @return BelongsTo<ExternalSystem, $this>
     */
    public function system(): BelongsTo
    {
        return $this->belongsTo(ExternalSystem::class, 'external_system_id');
    }
}
