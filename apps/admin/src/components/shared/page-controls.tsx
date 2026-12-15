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
      className="flex items-center justify-between gap-2 text-sm"
    >
      <Button
        variant="outline"
        disabled={disabled || meta.page <= 1}
        onClick={() => onChange(meta.page - 1)}
      >
        Previous
      </Button>
      Page {meta.page}
      <Button
        variant="outline"
        disabled={disabled || meta.page * meta.perPage >= meta.total}
        onClick={() => onChange(meta.page + 1)}
      >
        Next
      </Button>
    </nav>
  )
}
