<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\Privacy\ConsentManagement\Models\ConsentEvent;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class ConsentRevocationTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/consents';

    private const READ = [['recordKind' => 'observation', 'action' => 'read']];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_only_the_patient_revokes_and_it_is_final(): void
    {
        $id = $this->grant(self::READ)->assertCreated()->json('id');
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/revoke")->assertForbidden();
        $this->as($this->rival)->postJson(self::PATH."/{$id}/revoke")->assertNotFound();

        // Stopping access does not ask for the password again.
        $this->actingAs($this->patientUser->fresh())->withSession(['auth.password_confirmed_at' => 0])
            ->postJson(self::PATH."/{$id}/revoke")->assertOk()->assertJsonPath('status', 'revoked')->assertJsonPath('history.1.status', 'revoked');
        $this->postJson(self::PATH."/{$id}/revoke")->assertConflict();
        $this->grant(self::READ, ['requestId' => $id])->assertConflict();
        $this->grant(self::READ)->assertCreated();
    }

    public function test_a_consent_expires_by_itself(): void
    {
        $id = $this->grant(self::READ)->assertCreated()->json('id');
        $this->travel(31)->days();
        $this->as($this->patientUser)->getJson(self::PATH."/{$id}")->assertOk()->assertJsonPath('status', 'expired');
        $this->getJson(self::PATH.'?status=active')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'?status=expired')->assertOk()->assertJsonPath('meta.total', 1);
        $this->grant(self::READ)->assertCreated();
    }

    public function test_the_history_cannot_be_rewritten(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('The protection is a PostgreSQL trigger.');
        }
        $this->grant(self::READ)->assertCreated();
        $this->expectException(QueryException::class);
        ConsentEvent::query()->update(['event_type' => 'denied']);
    }
}
