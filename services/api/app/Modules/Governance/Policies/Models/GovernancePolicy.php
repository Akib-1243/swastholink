<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Models;

use App\Modules\Governance\Policies\Enums\GovernancePolicyStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A policy that governs the work of a workspace, or of the whole platform.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $policy_key
 * @property string $release
 * @property string $title
 * @property string|null $document_id
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $effective_from
 * @property \Illuminate\Support\Carbon|null $review_on
 * @property GovernancePolicyStatus $status
 * @property int $version
 */
final class GovernancePolicy extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'policy_key', 'release', 'title', 'document_id',
        'approved_by', 'effective_from', 'review_on', 'status'];

    protected $table = 'governance_policies';

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'review_on' => 'date',
            'status' => GovernancePolicyStatus::class,
        ];
    }
}
