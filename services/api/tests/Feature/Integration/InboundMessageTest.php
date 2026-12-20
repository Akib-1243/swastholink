<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\Interoperability\IntegrationGateway\Jobs\PurgeInboundMessagePayloads;
use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\ExchangeScenario;
use Tests\TestCase;

/** Inbound message store and replay (gap G-19, Slice 29). */
final class InboundMessageTest extends TestCase
{
    use ExchangeScenario, RefreshDatabase;

    private const string PATH = '/api/v1/interoperability/inbound-messages';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createExchangeScenario();
    }

    /**
     * Sends raw content with headers, as the external system would.
     *
     * @param  array<string, string>  $headers
     */
    private function postRaw(string $content, array $headers): TestResponse
    {
        $this->app['auth']->forgetGuards();
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'];
        foreach ($headers as $name => $value) {
            $server['HTTP_'.strtoupper(str_replace('-', '_', $name))] = $value;
        }

        return $this->flushSession()->call('POST', '/api/v1/exchanges/fhir/bundles', [], [], [], $server, $content);
    }

    public function test_every_bundle_from_a_connected_system_is_kept_with_its_outcome(): void
    {
        $exchange = $this->send($this->bundle())->assertStatus(202)->json('id');

        $page = $this->as($this->owner)->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.status', 'processed')->assertJsonPath('data.0.channel', 'fhir_r4')
            ->assertJsonPath('data.0.messageType', 'Bundle')->assertJsonPath('data.0.exchangeId', $exchange)
            ->assertJsonPath('data.0.exchangeStatus', 'completed')->assertJsonPath('data.0.attempts', 1)
            ->assertJsonPath('data.0.errorCode', null)->assertJsonPath('data.0.errorDetail', null)
            ->assertJsonPath('data.0.replayable', false)->assertJsonPath('data.0.externalSystem.name', 'City Lab');
        $shown = $this->as($this->owner)->getJson(self::PATH.'/'.$page->json('data.0.id'))->assertOk()->assertJsonPath('status', 'processed');
        $this->assertArrayNotHasKey('payload', $shown->json());
        // A processed message keeps its digest, never its content.
        $this->assertNull(InboundMessage::query()->sole()->payload);
        $this->assertSame(64, strlen(InboundMessage::query()->sole()->payload_digest));
        // Another workspace reads nothing.
        $this->as($this->rival)->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 0);
        $this->as($this->rival)->getJson(self::PATH.'/'.$page->json('data.0.id'))->assertNotFound();
    }

    public function test_the_same_key_is_stored_once_and_a_refused_bundle_is_kept_with_its_reason(): void
    {
        $this->send($this->bundle())->assertStatus(202);
        $this->send($this->bundle())->assertStatus(202);
        $this->assertDatabaseCount('inbound_messages', 1);
        // The same key with other content is refused and adds no message.
        $this->send($this->bundle(['DiagnosticReport' => ['conclusion' => 'Changed.']]))->assertConflict();
        $this->assertDatabaseCount('inbound_messages', 1);

        $this->map('LAB-1', null)->assertOk();
        $this->send($this->bundle(), 'to-fail')->assertJson(['status' => 'rejected', 'errorCode' => 'patient_not_mapped']);
        $failed = InboundMessage::query()->where('message_key', 'to-fail')->sole();
        $this->assertSame(['failed', 'patient_not_mapped'], [$failed->status->value, $failed->error_code]);
        $this->assertStringContainsString('patient_not_mapped', (string) $failed->error_detail);
        $this->assertSame(1, $failed->attempts);
        $this->assertNotNull($failed->getRawOriginal('payload'));
        $this->assertTrue($failed->isReplayable());
    }

    public function test_a_failed_message_can_be_replayed_once_the_problem_is_fixed(): void
    {
        $this->map('LAB-1', null)->assertOk();
        $exchange = $this->send($this->bundle(), 'replay-me')->assertJsonPath('status', 'rejected')->json('id');
        $id = InboundMessage::query()->where('message_key', 'replay-me')->sole()->id;

        $this->as($this->owner)->getJson(self::PATH.'/'.$id)->assertOk()
            ->assertJson(['status' => 'failed', 'replayable' => true, 'errorCode' => 'patient_not_mapped', 'exchangeId' => $exchange]);

        // Someone who may read the workspace but not manage it cannot replay.
        $this->as($this->doctor)->postJson(self::PATH.'/'.$id.'/replay')->assertForbidden();

        // Still unmapped: the replay runs, fails again and counts the attempt.
        $this->as($this->owner)->postJson(self::PATH.'/'.$id.'/replay')->assertOk()
            ->assertJson(['status' => 'failed', 'attempts' => 2, 'replayable' => true, 'errorCode' => 'patient_not_mapped']);
        $this->assertSame(2, $this->as($this->owner)->getJson("/api/v1/exchanges/{$exchange}")->json('attempts'));

        // After the mapping is fixed the same stored message goes through.
        $this->map('LAB-1', $this->patient)->assertOk();
        $this->as($this->owner)->postJson(self::PATH.'/'.$id.'/replay')->assertOk()
            ->assertJson(['status' => 'processed', 'attempts' => 3, 'replayable' => false, 'errorCode' => null, 'errorDetail' => null, 'exchangeStatus' => 'completed']);
        $this->assertDatabaseCount('diagnostic_reports', 1);
        $this->assertNull(InboundMessage::query()->sole()->payload);
        $this->assertSame(2, AuditEvent::query()->where('action', 'inbound_message.replay')->count());

        // A message that went through is not replayed again.
        $this->as($this->owner)->postJson(self::PATH.'/'.$id.'/replay')->assertConflict();
    }

    public function test_a_message_refused_before_import_is_kept_with_the_validator_text(): void
    {
        $bearer = ['Authorization' => 'Bearer '.$this->credential];

        // No usable Idempotency-Key: kept, without the content.
        $this->postRaw(json_encode(['connectionId' => $this->connection, 'bundle' => $this->bundle()]), $bearer + ['Idempotency-Key' => 'bad key'])->assertStatus(400);
        $noKey = InboundMessage::query()->where('error_code', 'invalid_key')->sole();
        $this->assertSame(['failed', 'Send an Idempotency-Key header.'], [$noKey->status->value, $noKey->error_detail]);
        $this->assertNull($noKey->getRawOriginal('payload'));
        $this->assertFalse($noKey->isReplayable());

        // A body that is not a bundle envelope: kept with the text, never reaches the exchange store.
        $this->postRaw('not json', $bearer + ['Idempotency-Key' => 'bad-body'])->assertStatus(400);
        $bad = InboundMessage::query()->where('error_code', 'invalid_request')->sole();
        $this->assertSame('Send a JSON object with connectionId and bundle.', $bad->error_detail);
        $this->assertNotNull($bad->getRawOriginal('payload'));

        // The credential of one connection cannot speak for another; the message stays with the real connection.
        $envelope = json_encode(['connectionId' => '0198c0de-0000-7000-8000-000000000001', 'bundle' => $this->bundle()], JSON_THROW_ON_ERROR);
        $this->postRaw($envelope, $bearer + ['Idempotency-Key' => 'wrong-connection'])->assertForbidden();
        $mismatch = InboundMessage::query()->where('error_code', 'connection_mismatch')->sole();
        $this->assertSame($this->connection, $mismatch->connection_id);
        $this->assertSame('This credential is for another connection.', $mismatch->error_detail);
        $this->assertDatabaseCount('exchange_transactions', 0);

        // Replaying the stored envelope finds it is not a bundle at all.
        $replayed = $this->as($this->owner)->postJson(self::PATH.'/'.$mismatch->id.'/replay')->assertOk()
            ->assertJson(['status' => 'failed', 'attempts' => 2, 'replayable' => false, 'errorCode' => 'invalid_bundle']);
        $this->assertNull(InboundMessage::query()->find($mismatch->id)?->payload);
        $this->assertNotNull($replayed->json('exchangeId'));
        $this->assertDatabaseCount('exchange_transactions', 1);
    }

    public function test_a_message_from_an_inactive_connection_is_not_replayed(): void
    {
        $this->map('LAB-1', null)->assertOk();
        $this->send($this->bundle(), 'revoked')->assertJsonPath('status', 'rejected');
        $id = InboundMessage::query()->where('message_key', 'revoked')->sole()->id;

        $this->as($this->owner)->postJson("/api/v1/system-connections/{$this->connection}/revoke")->assertOk();

        $this->as($this->owner)->postJson(self::PATH.'/'.$id.'/replay')->assertConflict();
        $this->assertSame(1, InboundMessage::query()->sole()->attempts);
    }

    public function test_a_waiting_message_is_not_kept_for_long(): void
    {
        $this->map('LAB-1', null)->assertOk();
        $this->send($this->bundle(), 'keep')->assertJsonPath('status', 'rejected');
        $id = InboundMessage::query()->sole()->id;
        $this->assertNotNull(InboundMessage::query()->sole()->getRawOriginal('payload'));

        $this->travel(InboundMessage::PAYLOAD_DAYS)->days();
        $this->travel(1)->minutes();
        $this->as($this->owner)->postJson(self::PATH.'/'.$id.'/replay')->assertConflict();
        PurgeInboundMessagePayloads::dispatchSync();
        $this->assertNull(InboundMessage::query()->sole()->getRawOriginal('payload'));
        $this->assertFalse(InboundMessage::query()->sole()->isReplayable());
    }
}
