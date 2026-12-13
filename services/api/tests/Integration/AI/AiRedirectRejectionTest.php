<?php
namespace Tests\Integration\AI;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Integrations\AI\AiClient;
final class AiRedirectRejectionTest extends TestCase {
 public function test_integration(): void {
 config(['intelligence.enabled'=>true,'intelligence.url'=>'http://ai:8001','intelligence.token'=>'service-test','intelligence.probe_token'=>'probe-test']);
 Http::fake(['*'=>Http::response('',302,['Location'=>'http://other/'])]); $this->assertFalse((new AiClient)->health());
 }
}
