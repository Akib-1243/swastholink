<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\SharedServices\Messaging\Enums\ThreadStatus;
use App\Modules\SharedServices\Messaging\Queries\MessageThreadQuery;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A conversation between a patient and professionals of one workspace. It gives no access to records, and is not for emergencies.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $patient_id
 * @property string|null $appointment_id
 * @property string $subject
 * @property ThreadStatus $status
 * @property Carbon $last_message_at
 * @property int $version
 * @property Carbon|null $created_at
 * @property int|null $unread_count Loaded by MessageThreadQuery.
 * @property-read Patient $patient
 * @property-read Collection<int, MessageParticipant> $participants
 */
final class MessageThread extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'patient_id', 'appointment_id', 'subject', 'status', 'last_message_at'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ThreadStatus::class, 'last_message_at' => 'datetime', 'unread_count' => 'integer'];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * @return HasMany<MessageParticipant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(MessageParticipant::class, 'thread_id');
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'thread_id');
    }
}
