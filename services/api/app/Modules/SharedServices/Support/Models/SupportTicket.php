<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Enums\SupportCategory;
use App\Modules\SharedServices\Support\Enums\TicketPriority;
use App\Modules\SharedServices\Support\Enums\TicketStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A user asks the platform for help. It is not for health information.
 *
 * @property string $id
 * @property string $requester_id
 * @property string|null $workspace_id
 * @property string $ticket_number
 * @property SupportCategory $category
 * @property string $subject
 * @property TicketPriority $priority
 * @property Carbon|null $escalated_at
 * @property Carbon|null $resolved_at
 * @property TicketStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 * @property-read User $requester
 */
final class SupportTicket extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['requester_id', 'workspace_id', 'ticket_number', 'category', 'subject', 'priority', 'escalated_at', 'resolved_at', 'status'];

    protected $attributes = ['status' => 'open', 'priority' => 'normal', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['category' => SupportCategory::class, 'priority' => TicketPriority::class, 'status' => TicketStatus::class, 'escalated_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    /**
     * @return HasMany<SupportMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class, 'ticket_id');
    }
}
