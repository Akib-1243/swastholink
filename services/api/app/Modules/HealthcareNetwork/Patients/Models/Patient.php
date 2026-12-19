<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string|null $user_id
 * @property string $display_name
 * @property Carbon|null $birth_date
 * @property string|null $administrative_gender
 * @property string $status
 * @property int $version
 * @property int|null $consented Loaded by PatientQuery.
 */
class Patient extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['user_id', 'display_name', 'birth_date', 'administrative_gender', 'status', 'name_en', 'name_bn', 'birth_date_estimated', 'phone_e164', 'marital_status', 'occupation'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'birth_date_estimated' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
