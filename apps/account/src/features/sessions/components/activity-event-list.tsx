import type { AccountAuditSummary } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"

function formatTimestamp(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return `${date.toISOString().slice(0, 16).replace("T", " ")} UTC`
}

/** One paginated list of sanitized account audit events. */
export function ActivityEventList({
  title,
  description,
  events,
  page,
  totalPages,
  onPage,
  loading,
  failed,
  isFetching,
  refetch,
  emptyMessage,
}: {
  readonly title: string
  readonly description: string
  readonly events: readonly AccountAuditSummary[]
  readonly page: number
  readonly totalPages: number
  readonly onPage: (page: number) => void
  readonly loading: boolean
  readonly failed: boolean
  readonly isFetching: boolean
  readonly refetch: () => void
  readonly emptyMessage: string
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">{title}</CardTitle>
        <CardDescription>{description}</CardDescription>
      </CardHeader>
      <CardContent className="space-y-3">
        {loading ? (
          <Skeleton className="h-40 w-full" />
        ) : failed ? (
          <ErrorState
            description={`Could not load ${title.toLowerCase()}.`}
            onRetry={refetch}
          />
        ) : events.length === 0 ? (
          <p className="text-sm text-muted-foreground" role="status">
            {emptyMessage}
          </p>
        ) : (
          <ol className="space-y-2">
            {events.map((event) => (
              <li
                key={event.id}
                className="flex items-start justify-between gap-2 rounded-2xl bg-muted/50 px-3.5 py-2.5 text-xs shadow-sm shadow-foreground/5"
              >
                <div className="min-w-0">
                  <p className="font-mono font-medium break-all">
                    {event.action}
                  </p>
                  <p className="text-muted-foreground">
                    {formatTimestamp(event.occurredAt)}
                  </p>
                  {event.reasonCode ? (
                    <p className="text-muted-foreground">
                      Reason: {event.reasonCode}
                    </p>
                  ) : null}
                </div>
                <Badge
                  variant={
                    event.outcome === "success" ? "secondary" : "destructive"
                  }
                  className="capitalize"
                >
                  {event.outcome}
                </Badge>
              </li>
            ))}
          </ol>
        )}
        {totalPages > 1 && !loading && !failed ? (
          <nav
            aria-label={`${title} pages`}
            className="flex items-center justify-between gap-3 pt-1"
          >
            <Button
              variant="outline"
              size="sm"
              disabled={page <= 1 || isFetching}
              onClick={() => onPage(Math.max(1, page - 1))}
            >
              Previous
            </Button>
            <p className="text-xs text-muted-foreground">
              Page {page} of {totalPages}
            </p>
            <Button
              variant="outline"
              size="sm"
              disabled={page >= totalPages || isFetching}
              onClick={() => onPage(Math.min(totalPages, page + 1))}
            >
              Next
            </Button>
          </nav>
        ) : null}
      </CardContent>
    </Card>
  )
}
