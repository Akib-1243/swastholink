<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Models;

use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestType;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A person asks to see, correct, take or erase their data.
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $patient_id
 * @property DataRequestType $request_type
 * @property string|null $details Encrypted before it is stored.
 * @property DataRequestStatus $status
 * @property Carbon $due_at
 * @property string|null $handled_by
 * @property string|null $reason_code
 * @property Carbon|null $resolved_at
 * @property int $version
 * @property Carbon|null $created_at
 */
final class DataSubjectRequest extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['user_id', 'patient_id', 'request_type', 'details', 'due_at', 'reason_code'];

    protected $attributes = ['status' => 'received', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'request_type' => DataRequestType::class,
            'details' => 'encrypted',
            'status' => DataRequestStatus::class,
            'due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }
}
