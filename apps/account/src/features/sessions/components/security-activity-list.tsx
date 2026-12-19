import type { AccountAuditSummary } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function SecurityActivityList({
  events,
}: {
  readonly events: readonly AccountAuditSummary[]
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Security activity</CardTitle>
        <CardDescription>
          Sanitized audit trail for your account.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-2">
        {events.length === 0 ? (
          <p className="text-sm text-muted-foreground">
            No recent security events recorded.
          </p>
        ) : (
          events.map((event) => (
            <div
              key={event.id}
              className="flex items-center justify-between gap-2 rounded-2xl bg-muted/50 px-3.5 py-2.5 text-xs shadow-sm shadow-foreground/5"
            >
              <div className="min-w-0">
                <p className="font-mono font-medium">{event.action}</p>
                <p className="text-muted-foreground">{event.occurredAt}</p>
              </div>
              <Badge
                variant={
                  event.outcome === "success" ? "secondary" : "destructive"
                }
              >
                {event.outcome}
              </Badge>
            </div>
          ))
        )}
      </CardContent>
    </Card>
  )
}
