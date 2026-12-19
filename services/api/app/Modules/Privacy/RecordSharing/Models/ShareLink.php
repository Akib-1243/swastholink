<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Models;

use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\RecordSharing\Enums\ShareLinkStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A selection of records for the provider named in one consent. Only a digest of the token is kept.
 *
 * @property string $id
 * @property string $consent_id
 * @property string $created_by
 * @property string $token_hash
 * @property Carbon $expires_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 */
final class ShareLink extends Model
{
    use HasUuids;

    protected $fillable = ['consent_id', 'created_by', 'token_hash', 'expires_at', 'revoked_at'];

    protected $hidden = ['token_hash'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'revoked_at' => 'datetime'];
    }

    public static function digest(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * @param  Builder<ShareLink>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('revoked_at')->where('expires_at', '>', now());
    }

    public function currentStatus(): ShareLinkStatus
    {
        return match (true) {
            // Revoking the consent ends every share made from it.
            $this->revoked_at !== null || $this->consent?->status === ConsentStatus::Revoked => ShareLinkStatus::Revoked,
            $this->expires_at->isFuture() => ShareLinkStatus::Active,
            default => ShareLinkStatus::Expired,
        };
    }

    /**
     * @return BelongsTo<Consent, $this>
     */
    public function consent(): BelongsTo
    {
        return $this->belongsTo(Consent::class, 'consent_id');
    }

    /**
     * @return HasMany<ShareLinkRecord, $this>
     */
    public function records(): HasMany
    {
        return $this->hasMany(ShareLinkRecord::class, 'share_link_id')->orderBy('record_id');
    }
}
