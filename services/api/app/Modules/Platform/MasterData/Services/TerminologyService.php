<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Services;

use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use App\Shared\Support\SearchTerm;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * The cached national terminology (gap X-03).
 *
 * Concepts live in `master_data_entries` under a reserved namespace — icd11,
 * loinc, ucum or dgda_drug — with the release they came from. This service is
 * the one place other modules ask whether a coded value is known.
 */
final class TerminologyService
{
    /**
     * @return list<string>
     */
    public function namespaces(): array
    {
        return array_values(array_map('strval', (array) config('terminology.namespaces', [])));
    }

    public function isKnownNamespace(string $namespace): bool
    {
        return in_array($namespace, $this->namespaces(), true);
    }

    /**
     * Active concepts of one namespace, filtered by a display/code search term.
     *
     * @return list<array{namespace: string, code: string, display: string, displayBn: string|null, release: string, status: string}>
     */
    public function search(string $namespace, ?string $query = null, int $limit = 20): array
    {
        $this->assertNamespace($namespace);
        $limit = max(1, min($limit, 50));

        $builder = MasterDataEntry::query()
            ->where('namespace', $namespace)
            ->where('status', 'active');
        SearchTerm::apply($builder, ['display', 'code'], $query);

        return $builder->orderBy('display')->orderBy('code')->limit($limit)->get()
            ->map(static fn (MasterDataEntry $entry): array => [
                'namespace' => $entry->namespace,
                'code' => $entry->code,
                'display' => $entry->display,
                'displayBn' => $entry->display_bn,
                'release' => $entry->release,
                'status' => $entry->status,
            ])->all();
    }

    /** Whether an active concept with this code is cached for the namespace. */
    public function has(string $namespace, string $code): bool
    {
        return MasterDataEntry::query()
            ->where('namespace', $namespace)
            ->where('code', Str::upper(trim($code)))
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Store concepts under one namespace and release. Re-importing a concept
     * updates its display instead of adding a second row. Returns how many
     * concepts were stored.
     *
     * @param  iterable<array{code?: mixed, display?: mixed, displayBn?: mixed}>  $concepts
     */
    public function import(string $namespace, string $release, iterable $concepts): int
    {
        $this->assertNamespace($namespace);
        $release = trim($release);

        if ($release === '' || strlen($release) > 32) {
            throw new InvalidArgumentException('A release label of 1 to 32 characters is required.');
        }

        $stored = 0;

        foreach ($concepts as $concept) {
            $code = Str::upper(trim(is_string($concept['code'] ?? null) ? $concept['code'] : ''));
            $display = trim(is_string($concept['display'] ?? null) ? $concept['display'] : '');

            if ($code === '' || strlen($code) > 64 || $display === '' || strlen($display) > 255) {
                continue;
            }

            $displayBn = $concept['displayBn'] ?? null;

            MasterDataEntry::query()->updateOrCreate(
                ['namespace' => $namespace, 'code' => $code, 'release' => $release],
                ['display' => $display, 'display_bn' => is_string($displayBn) && trim($displayBn) !== '' ? trim($displayBn) : null, 'status' => 'active'],
            );
            $stored++;
        }

        return $stored;
    }

    private function assertNamespace(string $namespace): void
    {
        if (! $this->isKnownNamespace($namespace)) {
            throw new InvalidArgumentException("Unknown terminology namespace '{$namespace}'.");
        }
    }
}
