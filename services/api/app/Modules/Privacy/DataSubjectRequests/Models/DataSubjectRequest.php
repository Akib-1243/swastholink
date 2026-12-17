<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Models;

use App\Modules\Privacy\DataSubjectRequests\Enums\DataSubjectRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataSubjectRequestType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A person's request to see, correct, restrict or delete their own data.
 *
 * The request belongs to the account that raised it.
 *
 * @property string $id
 * @property int $user_id
 * @property string|null $patient_id
 * @property DataSubjectRequestType $request_type
 * @property DataSubjectRequestStatus $status
 * @property Carbon|null $resolved_at
 * @property string|null $note
 * @property int $version
 */
final class DataSubjectRequest extends Model
{
    use HasUuids;

    protected $table = 'data_subject_requests';

    protected $fillable = ['user_id', 'patient_id', 'request_type', 'status', 'note', 'resolved_at'];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'request_type' => DataSubjectRequestType::class,
            'status' => DataSubjectRequestStatus::class,
            'resolved_at' => 'datetime',
        ];
    }
}
