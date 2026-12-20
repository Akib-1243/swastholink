<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\DTOs;

use InvalidArgumentException;

/** The bounded answer the private AI service returns for one task. */
final class IntelligenceResultData
{
    public const STATUSES = ['supported', 'missing', 'conflict', 'refused', 'awaiting_review'];

    /**
     * @param  list<string>  $sourceRefs
     */
    public function __construct(
        public readonly string $requestId,
        public readonly string $task,
        public readonly string $status,
        public readonly string $output,
        public readonly array $sourceRefs,
        public readonly string $model = 'synthetic-v1',
        public readonly string $mode = 'synthetic',
        public readonly ?string $executionId = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $status = (string) ($data['status'] ?? '');
        if (! in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Unknown result status.');
        }
        $refs = $data['source_refs'] ?? [];
        if (! is_array($refs) || count($refs) > 10) {
            throw new InvalidArgumentException('Invalid source references.');
        }
        $output = (string) ($data['output'] ?? '');
        if (strlen($output) > 1200) {
            throw new InvalidArgumentException('Output exceeds the local bound.');
        }

        return new self(
            (string) ($data['request_id'] ?? ''),
            (string) ($data['task'] ?? ''),
            $status,
            $output,
            array_values(array_map(static fn ($ref): string => (string) $ref, $refs)),
            (string) ($data['model'] ?? 'synthetic-v1'),
            (string) ($data['mode'] ?? 'synthetic'),
            isset($data['execution_id']) ? (string) $data['execution_id'] : null,
        );
    }

    public function requiresReview(): bool
    {
        return $this->status !== 'refused';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'request_id' => $this->requestId,
            'task' => $this->task,
            'status' => $this->status,
            'output' => $this->output,
            'source_refs' => $this->sourceRefs,
            'model' => $this->model,
            'mode' => $this->mode,
            'execution_id' => $this->executionId,
        ];
    }
}
