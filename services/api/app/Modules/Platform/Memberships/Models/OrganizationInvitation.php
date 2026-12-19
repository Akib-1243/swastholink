<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Enums\InvitationStatus;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * An invitation to join a workspace. The address and token are stored only as digests.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $invited_by
 * @property string $recipient_digest
 * @property string $token_digest
 * @property Carbon $expires_at
 * @property Carbon|null $accepted_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 */
class OrganizationInvitation extends Model
{
    use HasUuids;

    protected $table = 'membership_invitations';

    protected $fillable = ['workspace_id', 'invited_by', 'recipient_digest', 'token_digest', 'expires_at', 'role_id'];

    protected $hidden = ['recipient_digest', 'token_digest'];

    public static function recipientDigest(string $email): string
    {
        return hash_hmac('sha256', Str::lower(trim($email)), config('app.key'));
    }

    /** @param Builder<OrganizationInvitation> $query */
    public function scopePending(Builder $query): void
    {
        $query->whereNull('accepted_at')->whereNull('revoked_at');
    }

    /** Derived, because the daily cleanup closes an expired invitation by setting `revoked_at`. */
    public function status(): InvitationStatus
    {
        return match (true) {
            $this->accepted_at !== null => InvitationStatus::Accepted,
            $this->revoked_at !== null && $this->revoked_at->lt($this->expires_at) => InvitationStatus::Revoked,
            ! $this->expires_at->isFuture() => InvitationStatus::Expired,
            default => InvitationStatus::Open,
        };
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'accepted_at' => 'datetime', 'revoked_at' => 'datetime'];
    }
}
