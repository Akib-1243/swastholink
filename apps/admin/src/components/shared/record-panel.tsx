import { Button } from "@swastholink/ui/components/button"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { ReactNode } from "react"
import type { AdminRecord } from "@/hooks/use-record"
import { PasswordConfirmForm } from "./password-confirm-form"

/** Messages, password step and retry for one record. `children` renders the loaded data. */
export function RecordPanel<T>({
  record,
  children,
}: {
  readonly record: AdminRecord<T>
  readonly children: (data: T) => ReactNode
}) {
  const { data, problem, error, notice, busy } = record

  return (
    <>
      {error ? <StatusBanner tone="error" title={error} /> : null}
      {notice ? <StatusBanner tone="success" title={notice} /> : null}
      {busy ? (
        <p role="status" className="text-sm text-muted-foreground">
          Updating…
        </p>
      ) : null}
      {problem === "locked" && !busy ? (
        <PasswordConfirmForm onConfirm={record.unlock} />
      ) : null}
      {problem === "failed" && !busy ? (
        <Button variant="outline" onClick={record.reload}>
          Try again
        </Button>
      ) : null}
      {data ? children(data) : null}
    </>
  )
}
