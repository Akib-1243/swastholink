<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Queries;

use App\Modules\HealthcareAccess\Promotions\Models\Promotion;
use App\Modules\HealthcareAccess\Promotions\Policies\PromotionPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The promotion records a user may see.
 *
 * @extends RecordQuery<Promotion>
 */
final class PromotionQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'discountKind' => 'discount_kind',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(PromotionPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Promotion::class;
    }
}
