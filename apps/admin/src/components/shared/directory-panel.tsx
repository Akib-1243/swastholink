import { Card, CardContent } from "@swastholink/ui/components/card"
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
    <>
      {error ? <StatusBanner tone="error" title={error} /> : null}
      {notice ? <StatusBanner tone="success" title={notice} /> : null}
      {busy ? (
        <p role="status" className="text-sm text-muted-foreground">
          Updating…
        </p>
      ) : null}
      {!page && !busy ? (
        <PasswordConfirmForm onConfirm={directory.unlock} />
      ) : null}
      {page ? (
        <Card>
          <CardContent className="space-y-4">
            {page.data.length === 0 ? <p>No results.</p> : null}
            <ul className="divide-y">{page.data.map(renderRow)}</ul>
            <PageControls
              meta={page.meta}
              disabled={busy}
              onChange={directory.goToPage}
            />
          </CardContent>
        </Card>
      ) : null}
    </>
  )
}
