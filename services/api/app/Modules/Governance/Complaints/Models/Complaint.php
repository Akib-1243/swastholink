<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Models;

use App\Modules\Governance\Complaints\Enums\ComplaintStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A complaint made by a patient or a member of the public.
 *
 * The body of the complaint is encrypted before it is stored, because it may
 * describe a patient's care.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $submitted_by
 * @property string|null $patient_id
 * @property string $complaint_number
 * @property string $category
 * @property string $body_encrypted Encrypted before it is stored.
 * @property string|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $answered_at
 * @property ComplaintStatus $status
 * @property int $version
 */
final class Complaint extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'submitted_by', 'patient_id', 'complaint_number',
        'category', 'body_encrypted', 'assigned_to', 'answered_at', 'status'];

    protected $hidden = ['body_encrypted'];

    protected $attributes = ['status' => 'received', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'body_encrypted' => 'encrypted',
            'answered_at' => 'immutable_datetime',
            'status' => ComplaintStatus::class,
        ];
    }
}
