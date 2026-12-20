import { ButtonLink } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import type { SearchGroup } from "../api/search-directory"
import { categoryInfo, searchHref } from "../utils/search-categories"
import { SearchResultCard } from "./search-result-card"

/**
 * "All" results: one section per category that has matches, in the
 * directory's category order, each with its count and a "See all" link.
 */
export function SearchGroups({
  groups,
  q,
  sort,
}: {
  readonly groups: readonly SearchGroup[]
  readonly q?: string
  readonly sort: string
}) {
  const total = groups.reduce((sum, group) => sum + group.total, 0)
  return (
    <div className="space-y-10">
      <p className="text-sm text-muted-foreground" aria-live="polite">
        <span className="font-semibold text-foreground">
          {total === 1
            ? "1 result"
            : `${total.toLocaleString("en-GB")} results`}
        </span>
        {q ? ` for \u201c${q}\u201d` : ""} across{" "}
        {groups.length === 1 ? "1 category" : `${groups.length} categories`}
      </p>
      {groups.map((group) => {
        const info = categoryInfo(group.category)
        const Icon = icons[info.icon]
        const id = `results-${group.category}`
        return (
          <section
            key={group.category}
            aria-labelledby={id}
            className="space-y-4"
          >
            <div className="flex flex-wrap items-center justify-between gap-3">
              <h2
                id={id}
                className="flex items-center gap-2 text-lg font-medium text-foreground"
              >
                <Icon aria-hidden="true" className="size-5 text-primary" />
                {info.label}
                <span className="text-sm font-normal text-muted-foreground">
                  {group.total.toLocaleString("en-GB")}
                </span>
              </h2>
              {group.total > group.items.length ? (
                <ButtonLink
                  variant="outline"
                  size="sm"
                  className="rounded-full"
                  href={searchHref({ q, category: group.category, sort })}
                >
                  See all {group.total.toLocaleString("en-GB")}{" "}
                  {info.label.toLowerCase()}
                </ButtonLink>
              ) : null}
            </div>
            <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
              {group.items.map((item) => (
                <li key={item.id} className="h-full">
                  <SearchResultCard item={item} />
                </li>
              ))}
            </ul>
          </section>
        )
      })}
    </div>
  )
}
