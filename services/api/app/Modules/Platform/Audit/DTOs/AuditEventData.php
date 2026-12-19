<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\DTOs;

use App\Modules\Platform\Audit\Enums\AuditAction;
use Illuminate\Support\Carbon;

/**
 * Transport object describing a single auditable action.
 */
final readonly class AuditEventData
{
    public function __construct(
        public AuditAction $action,
        public string $targetType,
        public ?string $targetId = null,
        public string $outcome = 'success',
        public ?string $actorUserId = null,
        public ?string $workspaceId = null,
        public ?string $reasonCode = null,
        public ?string $correlationId = null,
        public ?string $requestId = null,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
        public ?Carbon $occurredAt = null,
        public ?string $roleCode = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        return new self(
            action: AuditAction::from((string) $attributes['action']),
            targetType: (string) $attributes['target_type'],
            targetId: isset($attributes['target_id']) ? (string) $attributes['target_id'] : null,
            outcome: (string) ($attributes['outcome'] ?? 'success'),
            actorUserId: isset($attributes['actor_user_id']) ? (string) $attributes['actor_user_id'] : null,
            workspaceId: isset($attributes['workspace_id']) ? (string) $attributes['workspace_id'] : null,
            reasonCode: isset($attributes['reason_code']) ? (string) $attributes['reason_code'] : null,
            correlationId: isset($attributes['correlation_id']) ? (string) $attributes['correlation_id'] : null,
            requestId: isset($attributes['request_id']) ? (string) $attributes['request_id'] : null,
            ipAddress: isset($attributes['ip_address']) ? (string) $attributes['ip_address'] : null,
            userAgent: isset($attributes['user_agent']) ? (string) $attributes['user_agent'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'action' => $this->action->value,
            'target_type' => $this->targetType,
            'target_id' => $this->targetId,
            'outcome' => $this->outcome,
            'actor_user_id' => $this->actorUserId,
            'workspace_id' => $this->workspaceId,
            'reason_code' => $this->reasonCode,
            'correlation_id' => $this->correlationId,
            'request_id' => $this->requestId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
        ];
    }
}
