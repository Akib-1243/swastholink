<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Services;

use App\Modules\Platform\Audit\Models\AuditLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Makes changes to past audit events detectable.
 *
 * Each finished day gets a checkpoint: a digest of its events that also covers
 * the previous day's digest. The database already refuses changes; this finds
 * changes made by someone who got around that.
 */
final class AuditIntegrityService
{
    /**
     * Seal every finished day that has no checkpoint yet.
     *
     * @return int The number of days sealed.
     */
    public function seal(): int
    {
        $last = DB::table('audit_checkpoints')->orderByDesc('day')->first();
        $first = $last->day ?? AuditLog::query()->min('occurred_at');
        if ($first === null) {
            return 0;
        }
        $day = Carbon::parse((string) $first, 'UTC')->startOfDay();
        $day = $last === null ? $day : $day->addDay();
        $previous = $last->digest ?? '';
        $sealed = 0;
        for (; $day->lt(now('UTC')->startOfDay()); $day->addDay()) {
            [$count, $previous] = $this->digest($day, $previous);
            DB::table('audit_checkpoints')->insert(['day' => $day->toDateString(), 'event_count' => $count, 'digest' => $previous, 'created_at' => now()]);
            $sealed++;
        }

        return $sealed;
    }

    /**
     * Days whose events no longer match their checkpoint.
     *
     * @return list<string>
     */
    public function violations(): array
    {
        $changed = [];
        $previous = '';
        foreach (DB::table('audit_checkpoints')->orderBy('day')->cursor() as $checkpoint) {
            $day = Carbon::parse($checkpoint->day, 'UTC')->startOfDay();
            [$count, $digest] = $this->digest($day, $previous);
            if ($count !== (int) $checkpoint->event_count || ! hash_equals($checkpoint->digest, $digest)) {
                $changed[] = $day->toDateString();
            }
            $previous = $checkpoint->digest;
        }

        return $changed;
    }

    /**
     * @return array{int, string}
     */
    private function digest(Carbon $day, string $previous): array
    {
        $hash = hash_init('sha256');
        hash_update($hash, $previous);
        $count = 0;
        $events = AuditLog::query()->where('occurred_at', '>=', $day)->where('occurred_at', '<', $day->copy()->addDay())
            ->orderBy('occurred_at')->orderBy('id')->cursor();
        foreach ($events as $event) {
            hash_update($hash, json_encode([$event->id, $event->actor_user_id, $event->workspace_id, $event->getAttribute('role_code'),
                $event->action, $event->target_type, $event->target_id, $event->outcome, $event->correlation_id, $event->request_id,
                $event->reason_code, $event->occurred_at->toIso8601ZuluString()], JSON_THROW_ON_ERROR)."\n");
            $count++;
        }

        return [$count, hash_final($hash)];
    }
}
