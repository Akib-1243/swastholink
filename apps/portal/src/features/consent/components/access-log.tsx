"use client"

import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { useAccessLog } from "../hooks/use-access-log"
import {
  accessLogErrorReason,
  fieldOf,
  formatAccessTime,
} from "../utils/access-log"

export function AccessLog() {
  const log = useAccessLog()

  if (log.isPending) {
    return (
      <p className="text-sm text-muted-foreground">
        Loading your access history…
      </p>
    )
  }

  if (log.isError) {
    return (
      <div className="space-y-2">
        <p role="alert" className="text-sm text-destructive">
          {accessLogErrorReason(log.error)}
        </p>
        <Button variant="outline" onClick={() => void log.refetch()}>
          Try again
        </Button>
      </div>
    )
  }

  const rows = log.data.rows

  return (
    <div className="space-y-3">
      {rows.length === 0 ? (
        <EmptyState
          icon="shield-check"
          title="Nobody has opened your records yet"
          description="When a clinician you have given consent to reads a record, it appears here."
        />
      ) : (
        <>
          <p className="text-sm text-muted-foreground">
            {rows.length === 1
              ? "One read is recorded."
              : `${rows.length} reads are recorded, newest first.`}
          </p>
          <ul className="space-y-2">
            {rows.map((row, index) => {
              const reader = fieldOf(row, "actorName", "actor", "actorId")
              const workspace = fieldOf(row, "workspaceId", "workspace")

              return (
                <li
                  key={fieldOf(row, "id") || String(index)}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <p className="text-sm">
                    {reader.length > 0 ? reader : "A clinician"} opened one of
                    your records
                    {workspace.length === 0
                      ? ""
                      : " through a connected organisation"}
                    .
                  </p>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {formatAccessTime(
                      fieldOf(row, "occurredAt", "createdAt", "at")
                    )}
                    {fieldOf(row, "outcome").length === 0
                      ? ""
                      : ` · ${fieldOf(row, "outcome")}`}
                  </p>
                </li>
              )
            })}
          </ul>
        </>
      )}

      <p className="text-xs text-muted-foreground">
        Removing a consent stops further access; it does not delete what was
        already read. Reading this page records nothing about you.
      </p>
    </div>
  )
}
