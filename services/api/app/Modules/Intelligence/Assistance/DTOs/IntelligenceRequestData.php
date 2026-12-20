<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\DTOs;

use App\Modules\Intelligence\Assistance\Enums\IntelligenceTaskType;
use InvalidArgumentException;

/** The bounded input of one synthetic intelligence request. */
final class IntelligenceRequestData
{
    public const FIXTURES = ['complete', 'incomplete', 'conflict', 'untrusted'];

    public const FIELDS = ['Sample label', 'Folder color', 'Review date'];

    public function __construct(
        public readonly string $taskType,
        public readonly string $fixture,
        public readonly string $field = 'Sample label',
        public readonly string $purpose = 'synthetic_review',
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        $task = IntelligenceTaskType::tryFrom((string) ($payload['task_type'] ?? ''));
        if ($task === null || $task === IntelligenceTaskType::DocumentExtraction) {
            throw new InvalidArgumentException('Unknown synthetic task.');
        }
        $fixture = (string) ($payload['fixture'] ?? '');
        if (! in_array($fixture, self::FIXTURES, true)) {
            throw new InvalidArgumentException('Unknown synthetic fixture.');
        }
        $field = (string) ($payload['field'] ?? 'Sample label');
        if (! in_array($field, self::FIELDS, true)) {
            throw new InvalidArgumentException('Unknown synthetic field.');
        }

        return new self($task->value, $fixture, $field);
    }

    /**
     * @return array<string, string>
     */
    public function toPayload(): array
    {
        return ['purpose' => $this->purpose, 'fixture' => $this->fixture, 'field' => $this->field];
    }
}
