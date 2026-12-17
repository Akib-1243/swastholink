<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\DataRetention\Enums\RetentionStatus;
use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use App\Modules\Privacy\DataRetention\Requests\ReviewRetentionRuleRequest;

/** Call inside a transaction. */
final class ReviewRetentionRule
{
    public function __construct(private AuditService $audit) {}

    public function handle(ReviewRetentionRuleRequest $request, RetentionRule $rule): void
    {
        $request->validated('decision') === 'activate' ? $this->activate($request, $rule) : $this->retire($request, $rule);
    }

    /** One active rule for each kind and jurisdiction: the new one replaces the old one. */
    private function activate(ReviewRetentionRuleRequest $request, RetentionRule $rule): void
    {
        $rules = RetentionRule::query()->where('record_kind', $rule->record_kind)->where('jurisdiction', $rule->jurisdiction)
            ->orderBy('id')->lockForUpdate()->get();
        abort_unless($rule->refresh()->status === RetentionStatus::Draft, 409, 'Only a draft can be activated.');

        foreach ($rules->where('status', RetentionStatus::Active) as $current) {
            $current->changeAtVersion($current->version, ['status' => RetentionStatus::Retired]);
            $this->audit->record($request, 'retention_rule.retire', 'retention_rule', $current->id);
        }
        $rule->changeAtVersion($request->integer('version'), ['status' => RetentionStatus::Active, 'approved_by' => $request->user()?->getKey()]);
        $this->audit->record($request, 'retention_rule.activate', 'retention_rule', $rule->id);
    }

    private function retire(ReviewRetentionRuleRequest $request, RetentionRule $rule): void
    {
        abort_if($rule->status === RetentionStatus::Retired, 409, 'This rule is already retired.');
        $rule->changeAtVersion($request->integer('version'), ['status' => RetentionStatus::Retired]);
        $this->audit->record($request, 'retention_rule.retire', 'retention_rule', $rule->id);
    }
}
