import type { DiscoveryCategory } from "@swastholink/contracts"
import { SearchSort } from "./search-sort"

/** Result count on the left, sort on the right, above the result grid. */
export function SearchToolbar({
  total,
  q,
  category,
  sort,
  scopeLabel,
}: {
  readonly total: number
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort: string
  /** The category being searched, in words, or "all categories". */
  readonly scopeLabel: string
}) {
  return (
    <div className="flex flex-wrap items-center justify-between gap-3">
      <p className="text-sm text-muted-foreground" aria-live="polite">
        <span className="font-semibold text-foreground">
          {total === 1
            ? "1 result"
            : `${total.toLocaleString("en-GB")} results`}
        </span>
        {q ? ` for \u201c${q}\u201d` : ""} in {scopeLabel}
      </p>
      <SearchSort q={q} category={category} sort={sort} />
    </div>
  )
}
