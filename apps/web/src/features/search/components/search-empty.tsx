import type { DiscoveryCategory } from "@swastholink/contracts"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import {
  categoryBrowseHref,
  searchCategories,
} from "../utils/search-categories"

/** Shown when a search has no matches: a hint and one tile per directory to browse instead. */
export function SearchEmpty({
  q,
  category,
}: {
  readonly q?: string
  readonly category?: DiscoveryCategory
}) {
  return (
    <EmptyState
      icon="search"
      className="rounded-3xl bg-muted/40"
      title={q ? `No results for \u201c${q}\u201d` : "Nothing to show yet"}
      description="Try a shorter word, check the spelling, or browse a directory instead."
      action={
        <ul
          className="flex flex-wrap justify-center gap-2"
          aria-label="Browse directories"
        >
          {searchCategories.map((entry) => {
            const Icon = icons[entry.icon]
            return (
              <li key={entry.value}>
                <Link
                  href={categoryBrowseHref(entry.value)}
                  aria-current={entry.value === category ? "true" : undefined}
                  className="inline-flex items-center gap-2 rounded-full bg-card px-4 py-2 text-sm font-medium text-foreground shadow-sm shadow-foreground/5 transition duration-300 outline-none hover:-translate-y-0.5 hover:text-primary hover:shadow-lg hover:shadow-primary/10 focus-visible:ring-3 focus-visible:ring-ring/50 motion-reduce:transition-none"
                >
                  <Icon aria-hidden="true" className="size-4 text-primary" />
                  {entry.label}
                </Link>
              </li>
            )
          })}
        </ul>
      }
    />
  )
}
