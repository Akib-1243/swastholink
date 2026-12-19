import type { AccountSessionSummary } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function ActiveSessionList({
  sessions,
  disabled,
  onRevoke,
}: {
  readonly sessions: readonly AccountSessionSummary[]
  readonly disabled: boolean
  readonly onRevoke: (handle: string) => void
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Active sessions</CardTitle>
        <CardDescription>
          Opaque session handles — session secrets are never exposed.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-3">
        {sessions.map((item) => (
          <div
            key={item.revocationHandle}
            className="flex items-center justify-between gap-2 rounded-2xl bg-muted/50 px-3.5 py-2.5 text-sm shadow-sm shadow-foreground/5"
          >
            <div className="min-w-0">
              <p className="truncate font-medium">{item.deviceLabel}</p>
              <p className="text-xs text-muted-foreground">
                Last active: {item.lastActiveAt}
              </p>
            </div>
            {item.isCurrent ? (
              <Badge variant="secondary">Current</Badge>
            ) : (
              <Button
                variant="ghost"
                size="xs"
                disabled={disabled}
                onClick={() => onRevoke(item.revocationHandle)}
              >
                Revoke
              </Button>
            )}
          </div>
        ))}
      </CardContent>
    </Card>
  )
}
