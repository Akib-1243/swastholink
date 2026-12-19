<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $status
 * @property string|null $pending_email
 * @property string|null $email_change_digest
 * @property Carbon|null $email_change_expires_at
 * @property int $session_epoch
 */
#[Fillable(['name', 'email', 'password', 'status', 'session_epoch'])]
#[Hidden(['password', 'remember_token', 'session_epoch', 'pending_email', 'email_change_digest', 'email_change_expires_at'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'active',
        'session_epoch' => 1,
    ];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_change_expires_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'session_epoch' => 'integer',
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    /**
     * @return HasMany<Membership, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class, 'user_id');
    }

    /**
     * @return HasMany<Workspace, $this>
     */
    public function ownedWorkspaces(): HasMany
    {
        return $this->hasMany(Workspace::class, 'owner_user_id');
    }

    /**
     * @return HasOne<Patient, $this>
     */
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class, 'user_id');
    }

    /**
     * @return HasOne<Professional, $this>
     */
    public function professional(): HasOne
    {
        return $this->hasOne(Professional::class, 'user_id');
    }
}
