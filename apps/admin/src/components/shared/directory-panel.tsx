import { Card, CardContent } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import type { ReactNode } from "react"
import type { Directory } from "@/hooks/use-directory"
import { PageControls } from "./page-controls"
import { PasswordConfirmForm } from "./password-confirm-form"

/** Messages, password step, rows and paging for a directory. `renderRow` returns an `<li>`. */
export function DirectoryPanel<T>({
  directory,
  renderRow,
}: {
  readonly directory: Directory<T>
  readonly renderRow: (row: T) => ReactNode
}) {
  const { page, error, notice, busy } = directory

  return (
    <div className="space-y-4">
      {error ? (
        <StatusBanner tone="error" title={error} className="border-0" />
      ) : null}
      {notice ? (
        <StatusBanner tone="success" title={notice} className="border-0" />
      ) : null}
      {busy ? (
        <p role="status" className="text-sm text-muted-foreground">
          Updating…
        </p>
      ) : null}
      {!page && !busy ? (
        <PasswordConfirmForm onConfirm={directory.unlock} />
      ) : null}
      {page ? (
        <Card className="rounded-3xl">
          <CardContent className="space-y-4">
            {page.data.length === 0 ? (
              <EmptyState
                icon="file-text"
                className="rounded-2xl bg-muted/40"
                title="No results."
                description="Nothing matches this view yet."
              />
            ) : (
              <ul className="divide-y divide-border/60">
                {page.data.map(renderRow)}
              </ul>
            )}
            <PageControls
              meta={page.meta}
              disabled={busy}
              onChange={directory.goToPage}
            />
          </CardContent>
        </Card>
      ) : null}
    </div>
  )
}
