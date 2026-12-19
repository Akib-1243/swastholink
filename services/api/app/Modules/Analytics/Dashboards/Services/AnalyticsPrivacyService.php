<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Dashboards\Services;

/**
 * Keeps small groups out of analytics, so no figure can point at one person.
 * A count between one and nine is shown as null; a breakdown drops such rows.
 */
final class AnalyticsPrivacyService
{
    public const int MIN_COUNT = 10;

    public function count(int $count): ?int
    {
        return $count > 0 && $count < self::MIN_COUNT ? null : $count;
    }

    /**
     * @param  iterable<object{key: string|null, total: int|string}>  $rows
     * @return list<array{key: string, count: int}>
     */
    public function breakdown(iterable $rows): array
    {
        $kept = [];
        foreach ($rows as $row) {
            if ($row->key !== null && (int) $row->total >= self::MIN_COUNT) {
                $kept[] = ['key' => (string) $row->key, 'count' => (int) $row->total];
            }
        }

        return $kept;
    }
}
