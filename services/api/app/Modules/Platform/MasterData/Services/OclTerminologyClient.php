<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use RuntimeException;

/**
 * Reads concepts from the national OCL terminology server.
 *
 * Disabled by default and refuses to guess: the collection path for a namespace
 * must be configured (OCL_PATH_*), and the server's response must be a list of
 * concepts (or an object with a `results` list) whose items carry a code and a
 * display name. Nothing is called until the owner enables it.
 */
final class OclTerminologyClient
{
    public function __construct(private HttpFactory $http) {}

    public function ready(): bool
    {
        return (bool) config('terminology.ocl.enabled') && filled(config('terminology.ocl.base_url'));
    }

    /**
     * @return list<array{code: string, display: string, displayBn: string|null}>
     *
     * @throws RuntimeException when sync is disabled, no path is configured, or the response is not understood
     */
    public function concepts(string $namespace, ?string $query = null, int $limit = 100): array
    {
        if (! $this->ready()) {
            throw new RuntimeException('Terminology sync is disabled. Set TERMINOLOGY_SYNC_ENABLED and OCL_BASE_URL.');
        }

        $path = trim((string) config("terminology.ocl.paths.{$namespace}"), '/');

        if ($path === '') {
            throw new RuntimeException("No OCL collection path is configured for '{$namespace}'. Set OCL_PATH_".strtoupper($namespace).'.');
        }

        $limit = max(1, min($limit, 500));
        $url = rtrim((string) config('terminology.ocl.base_url'), '/').'/'.$path.'/';

        $response = $this->http->withToken((string) config('terminology.ocl.token'))
            ->acceptJson()
            ->timeout((int) config('terminology.ocl.timeout', 15))
            ->get($url, array_filter(['q' => $query, 'limit' => $limit], static fn (mixed $value): bool => $value !== null));

        $response->throw();

        $payload = $response->json();
        $items = is_array($payload) && array_is_list($payload)
            ? $payload
            : (is_array($payload) && is_array($payload['results'] ?? null) ? $payload['results'] : null);

        if ($items === null) {
            throw new RuntimeException('The OCL response was not a list of concepts.');
        }

        $concepts = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $code = $item['code'] ?? $item['external_id'] ?? null;
            $display = $item['display_name'] ?? $item['display'] ?? $item['name'] ?? null;

            if (! is_string($code) || ! is_string($display) || trim($code) === '' || trim($display) === '') {
                continue;
            }

            $displayBn = $item['display_name_bn'] ?? null;
            $concepts[] = [
                'code' => trim($code),
                'display' => trim($display),
                'displayBn' => is_string($displayBn) && trim($displayBn) !== '' ? trim($displayBn) : null,
            ];
        }

        return $concepts;
    }
}
