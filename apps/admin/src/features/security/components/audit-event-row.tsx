import type { AccountAuditSummary } from "@swastholink/contracts"

export function AuditEventRow({
  event,
}: {
  readonly event: AccountAuditSummary
}) {
  return (
    <li className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
      <div>
        <strong>{event.action}</strong>
        <p className="text-muted-foreground">
          {event.occurredAt} · {event.outcome}
        </p>
      </div>
      <details>
        <summary className="cursor-pointer">Event details</summary>
        <p className="break-all">
          {event.targetType} {event.targetId} {event.reasonCode}
        </p>
      </details>
    </li>
  )
}
