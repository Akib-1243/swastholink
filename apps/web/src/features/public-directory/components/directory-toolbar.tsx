import { Button } from "@swastholink/ui/components/button"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { cn } from "@swastholink/ui/lib/utils"
import { LayoutGridIcon, ListIcon } from "lucide-react"
import Link from "next/link"
import type { ReactNode } from "react"
import type {
  DirectoryQuery,
  DirectorySortOption,
} from "../types/directory-query"
import { AutoSubmitForm } from "./auto-submit-form"
import { HiddenFilters } from "./hidden-filters"

/** Result count, sort, the grid or list switch, and the phone filter button. */
export function DirectoryToolbar({
  href,
  query,
  total,
  sorts,
  viewHref,
  filterButton,
}: {
  readonly href: string
  readonly query: DirectoryQuery
  /** `null` while the count is not known, such as after an error. */
  readonly total: number | null
  readonly sorts: readonly DirectorySortOption[]
  readonly viewHref: (view: DirectoryQuery["view"]) => string
  readonly filterButton?: ReactNode
}) {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <p className="mr-auto text-sm text-muted-foreground" aria-live="polite">
        {total === null ? null : total === 1 ? "1 result" : `${total} results`}
        {total !== null && query.q ? ` for “${query.q}”` : ""}
      </p>
      {filterButton}
      <AutoSubmitForm
        action={href}
        aria-label="Sort"
        className="flex items-center gap-2"
      >
        <HiddenFilters query={query} omit={["sort"]} />
        <label
          htmlFor="directory-sort"
          className="text-sm text-muted-foreground"
        >
          Sort
        </label>
        <NativeSelect
          id="directory-sort"
          name="sort"
          defaultValue={query.sort}
          size="sm"
        >
          {sorts.map((option) => (
            <NativeSelectOption key={option.value} value={option.value}>
              {option.label}
            </NativeSelectOption>
          ))}
        </NativeSelect>
        <noscript>
          <Button type="submit" size="sm" variant="outline">
            Sort
          </Button>
        </noscript>
      </AutoSubmitForm>
      <nav
        aria-label="Result layout"
        className="flex rounded-full bg-muted/60 p-1"
      >
        {(
          [
            { view: "grid", label: "Grid", Icon: LayoutGridIcon },
            { view: "list", label: "List", Icon: ListIcon },
          ] as const
        ).map(({ view, label, Icon }) => (
          <Link
            key={view}
            href={viewHref(view)}
            aria-current={query.view === view ? "page" : undefined}
            className={cn(
              "inline-flex size-8 items-center justify-center rounded-full text-muted-foreground transition-colors outline-none hover:text-foreground focus-visible:ring-3 focus-visible:ring-ring/50",
              query.view === view &&
                "bg-card text-foreground shadow-sm shadow-foreground/5"
            )}
          >
            <Icon aria-hidden="true" className="size-4" />
            <span className="sr-only">{label} view</span>
          </Link>
        ))}
      </nav>
    </div>
  )
}
