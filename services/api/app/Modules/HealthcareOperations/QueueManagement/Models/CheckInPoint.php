<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Models;

use App\Modules\HealthcareOperations\QueueManagement\Enums\QueueTicketStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A place where a patient may check in to a queue.
 *
 * The check-in point belongs to a workspace, so only the people who work in
 * that workspace may act on it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $facility_id
 * @property string|null $department_id
 * @property string $name
 * @property string $token_digest
 * @property string $status
 * @property int $version
 */
final class CheckInPoint extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'facility_id', 'department_id', 'name', 'token_digest', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => 'string'];
    }
}
