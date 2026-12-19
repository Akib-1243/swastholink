import type { OffsetPage } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"

/** Previous and next buttons for a server-paged list. */
export function PageControls({
  meta,
  disabled = false,
  onChange,
}: {
  readonly meta: OffsetPage<unknown>["meta"]
  readonly disabled?: boolean
  readonly onChange: (page: number) => void
}) {
  return (
    <nav
      aria-label="Pages"
      className="flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-muted/40 px-4 py-3 text-sm text-muted-foreground"
    >
      <Button
        variant="outline"
        size="sm"
        className="rounded-full"
        disabled={disabled || meta.page <= 1}
        onClick={() => onChange(meta.page - 1)}
      >
        Previous
      </Button>
      <span>Page {meta.page}</span>
      <Button
        variant="outline"
        size="sm"
        className="rounded-full"
        disabled={disabled || meta.page * meta.perPage >= meta.total}
        onClick={() => onChange(meta.page + 1)}
      >
        Next
      </Button>
    </nav>
  )
}
