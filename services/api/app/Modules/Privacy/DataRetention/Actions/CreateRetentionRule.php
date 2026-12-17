<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use App\Modules\Privacy\DataRetention\Requests\StoreRetentionRuleRequest;

/**
 * A new retention rule.
 *
 * The rule starts as a draft, so it changes nothing about what is kept until
 * somebody reviews it and activates it.
 *
 * Call inside a transaction.
 */
final class CreateRetentionRule
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreRetentionRuleRequest $request): RetentionRule
    {
        $attributes = $request->ruleAttributes();

        // A rule that keeps nothing for a length of time makes no sense.
        abort_if(
            $attributes['action'] !== 'keep' && $attributes['retention_days'] === null,
            422,
            'A rule that deletes or anonymises needs a number of days.',
        );

        $rule = RetentionRule::query()->create($attributes);
        $this->audit->record($request, 'retention_rule.create', 'retention_rule', $rule->id);

        return $rule;
    }
}
