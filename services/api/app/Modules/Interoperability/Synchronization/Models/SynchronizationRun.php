<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Models;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\Synchronization\Enums\SynchronizationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One round of work on a connection. The cursor is the last exchange that was imported.
 *
 * @property string $id
 * @property string $connection_id
 * @property SynchronizationStatus $status
 * @property string|null $cursor_before
 * @property string|null $cursor_after
 * @property int $exchange_count
 * @property int $imported_count
 * @property Carbon $started_at
 * @property Carbon|null $finished_at
 */
final class SynchronizationRun extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'sync_runs';

    protected $fillable = ['connection_id', 'status', 'cursor_before', 'cursor_after', 'exchange_count', 'imported_count', 'started_at', 'finished_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => SynchronizationStatus::class, 'started_at' => 'datetime', 'finished_at' => 'datetime', 'exchange_count' => 'integer', 'imported_count' => 'integer'];
    }

    /**
     * @return BelongsTo<IntegrationConnection, $this>
     */
    public function connection(): BelongsTo
    {
        return $this->belongsTo(IntegrationConnection::class, 'connection_id');
    }
}
