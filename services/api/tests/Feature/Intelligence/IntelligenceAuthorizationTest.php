<?php

declare(strict_types=1);

namespace Tests\Feature\Intelligence;

use App\Integrations\AI\AiClient;
use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use App\Modules\Intelligence\Assistance\DTOs\IntelligenceRequestData;
use App\Modules\Intelligence\Assistance\Enums\IntelligenceTaskType;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use InvalidArgumentException;
use Tests\TestCase;

final class IntelligenceAuthorizationTest extends TestCase
{
    public function test_task_catalogue_covers_every_synthetic_path(): void
    {
        $tasks = IntelligenceTaskType::values();
        foreach (array_keys(SyntheticRunner::PATHS) as $task) {
            $this->assertContains($task, $tasks);
        }
        $this->assertContains('document_extraction', $tasks);
        $this->assertNull(IntelligenceTaskType::DocumentExtraction->syntheticKey());
        $this->assertSame('assistant', IntelligenceTaskType::Assistant->syntheticKey());
    }

    public function test_gateway_is_bound_to_the_ai_client(): void
    {
        $this->assertInstanceOf(AiClient::class, $this->app->make(IntelligenceGateway::class));
    }

    public function test_request_dto_accepts_a_bounded_synthetic_input(): void
    {
        $data = IntelligenceRequestData::fromArray(['task_type' => 'assistant', 'fixture' => 'complete']);
        $this->assertSame('assistant', $data->taskType);
        $this->assertSame(['purpose' => 'synthetic_review', 'fixture' => 'complete', 'field' => 'Sample label'], $data->toPayload());
    }

    public function test_request_dto_rejects_document_extraction(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IntelligenceRequestData::fromArray(['task_type' => 'document_extraction', 'fixture' => 'complete']);
    }

    public function test_request_dto_rejects_an_unknown_fixture(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IntelligenceRequestData::fromArray(['task_type' => 'assistant', 'fixture' => 'live']);
    }
}
