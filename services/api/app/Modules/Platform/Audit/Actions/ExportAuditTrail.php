<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Actions;

use App\Modules\Platform\Audit\Queries\AuditLogQuery;
use App\Modules\Platform\Audit\Resources\AuditLogResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\Request;

/**
 * Export the events the reader may see as CSV, and record that they were exported.
 */
final class ExportAuditTrail
{
    public const int LIMIT = 5000;

    public function __construct(private AuditLogQuery $events, private AuditService $audit) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array{filename: string, count: int, content: string}
     */
    public function handle(Request $request, array $filters): array
    {
        $events = $this->events->filtered($request->user(), $filters)->limit(self::LIMIT + 1)->get();
        // An incomplete export must never look complete.
        abort_if($events->count() > self::LIMIT, 422, 'Too many events. Choose a shorter period.');

        $file = fopen('php://temp', 'r+');
        $columns = ['id', 'occurredAt', 'category', 'action', 'outcome', 'reasonCode', 'targetType', 'targetId', 'workspaceId', 'correlationId'];
        fputcsv($file, $columns, escape: '');
        foreach ($events as $event) {
            $row = (new AuditLogResource($event))->resolve($request);
            fputcsv($file, array_map(static fn (string $column): string => (string) $row[$column], $columns), escape: '');
        }
        rewind($file);
        $content = (string) stream_get_contents($file);
        fclose($file);
        $this->audit->record($request, 'audit.export', 'audit_event', workspaceId: $filters['workspaceId'] ?? null);

        return ['filename' => 'audit-'.now()->format('Y-m-d').'.csv', 'count' => $events->count(), 'content' => $content];
    }
}
