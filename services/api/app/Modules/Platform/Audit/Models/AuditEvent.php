<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string|null $actor_user_id
 * @property string|null $workspace_id
 * @property string $action
 * @property string $target_type
 * @property string|null $target_id
 * @property string $outcome
 * @property string $correlation_id
 * @property string|null $request_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $reason_code
 * @property Carbon $occurred_at
 */
class AuditEvent extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'actor_user_id',
        'workspace_id',
        'role_code',
        'action',
        'target_type',
        'target_id',
        'outcome',
        'correlation_id',
        'request_id',
        'ip_address',
        'user_agent',
        'reason_code',
        'occurred_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }
}
