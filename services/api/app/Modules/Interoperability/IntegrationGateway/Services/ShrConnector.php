<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Services;

use App\Modules\Interoperability\IntegrationGateway\Enums\ShrSubmissionStatus;
use App\Modules\Interoperability\IntegrationGateway\Models\ShrSubmission;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Outbound Shared Health Record connector (gap G-20).
 *
 * Stays off until DGHS approves an endpoint (R-02, R-08): while the flag is off, or no secure endpoint is
 * configured, every send and retry is refused with 503 and nothing leaves the system. No authentication
 * scheme is assumed: the headers are only those our side defines (correlation, IG version, user agent).
 */
final class ShrConnector
{
    public function __construct(private ShrBundleMapper $mapper) {}

    public function enabled(): bool
    {
        return (bool) config('interoperability.shr.enabled', false);
    }

    public function endpoint(): ?string
    {
        $endpoint = config('interoperability.shr.endpoint');

        return is_string($endpoint) && trim($endpoint) !== '' ? trim($endpoint) : null;
    }

    /**
     * @return array{enabled: bool, endpointConfigured: bool, igVersion: string}
     */
    public function status(): array
    {
        return [
            'enabled' => $this->enabled(),
            'endpointConfigured' => $this->endpoint() !== null,
            'igVersion' => (string) config('interoperability.shr.ig_version'),
        ];
    }

    /** Refuses unless the connector is switched on and has a secure endpoint (gap G-20). */
    public function assertReady(): void
    {
        abort_unless($this->enabled(), 503, 'The Shared Health Record connector is disabled until DGHS approves an endpoint.');
        $endpoint = $this->endpoint();
        abort_if($endpoint === null, 503, 'The Shared Health Record endpoint is not configured.');
        abort_unless(str_starts_with($endpoint, 'https://'), 503, 'The Shared Health Record endpoint must use https.');
    }

    /** Builds the bundle from the workspace's records and sends it to the endpoint. One attempt. */
    public function send(ShrSubmission $submission): ShrSubmission
    {
        $this->assertReady();
        $bundle = $this->mapper->bundle($submission->patient, $submission->workspace_id);
        $body = json_encode($bundle, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        $submission->fill([
            'bundle_digest' => hash('sha256', $body),
            'resource_count' => count($bundle['entry']),
            'attempts' => $submission->attempts + 1,
        ])->save();

        $responseCode = null;
        $error = null;
        $detail = null;

        try {
            $response = Http::withHeaders([
                'X-Correlation-Id' => $submission->id,
                'X-SHR-IG-Version' => (string) config('interoperability.shr.ig_version'),
                'User-Agent' => 'SwasthoLink-SHR/1',
            ])->accept('application/fhir+json')
                ->timeout((int) config('interoperability.shr.timeout', 15))
                ->withBody($body, 'application/fhir+json')
                ->post((string) $this->endpoint());

            $responseCode = $response->status();
            if (! $response->successful()) {
                $error = 'http_error';
                $detail = 'The SHR endpoint answered '.$responseCode.'.';
            }
        } catch (Throwable) {
            $error = 'connection_error';
            $detail = 'The SHR endpoint could not be reached.';
        }

        $sent = $error === null;

        $submission->fill([
            'status' => $sent ? ShrSubmissionStatus::Sent : ShrSubmissionStatus::Failed,
            'response_code' => $responseCode,
            'error_code' => $error,
            'error_detail' => $detail,
            'submitted_at' => $sent ? now() : $submission->submitted_at,
        ])->save();

        return $submission;
    }
}
