<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Models;

use App\Modules\Governance\RiskManagement\Enums\RiskRegisterStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A risk that a workspace has registered.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $title
 * @property string $description
 * @property int $likelihood
 * @property int $impact
 * @property string $owner_id
 * @property string|null $treatment
 * @property \Illuminate\Support\Carbon|null $review_on
 * @property RiskRegisterStatus $status
 * @property int $version
 */
final class RiskRegister extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'title', 'description', 'likelihood', 'impact',
        'owner_id', 'treatment', 'review_on', 'status'];

    protected $table = 'risk_register';

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'likelihood' => 'integer',
            'impact' => 'integer',
            'review_on' => 'date',
            'status' => RiskRegisterStatus::class,
        ];
    }
}
