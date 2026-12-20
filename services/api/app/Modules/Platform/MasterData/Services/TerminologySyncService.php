<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Services;

/**
 * Pulls concepts from the national OCL server into the local cache.
 *
 * Off until TERMINOLOGY_SYNC_ENABLED is true and the namespace path is set;
 * see OclTerminologyClient.
 */
final class TerminologySyncService
{
    public function __construct(
        private OclTerminologyClient $client,
        private TerminologyService $terminology,
    ) {}

    /**
     * @return array{namespace: string, release: string, fetched: int, imported: int}
     */
    public function sync(string $namespace, ?string $release = null, ?string $query = null, int $limit = 100): array
    {
        $release = $release ?? (string) config('terminology.default_release', 'local');

        $concepts = $this->client->concepts($namespace, $query, $limit);
        $imported = $this->terminology->import($namespace, $release, $concepts);

        return ['namespace' => $namespace, 'release' => $release, 'fetched' => count($concepts), 'imported' => $imported];
    }
}
