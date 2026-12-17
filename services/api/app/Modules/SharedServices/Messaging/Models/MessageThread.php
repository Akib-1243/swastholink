<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string|null $patient_id
 * @property string|null $workspace_id
 * @property string $subject
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $last_message_at
 * @property int $version
 */
final class MessageThread extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'workspace_id', 'subject', 'status', 'last_message_at'];

    protected $table = 'message_threads';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'last_message_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(MessageParticipant::class, 'message_thread_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'message_thread_id');
    }
}
