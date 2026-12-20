import type { DiscoveryCategory } from "@swastholink/contracts"
import { SearchCategoryTabs } from "./search-category-tabs"
import { SearchForm } from "./search-form"

/**
 * The top of `/search`: the page heading, the large search pill and the
 * category tabs, centred on a soft brand glow.
 */
export function SearchHero({
  q,
  category,
  sort,
  counts,
}: {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort: string
  readonly counts?: Partial<Record<DiscoveryCategory, number>>
}) {
  return (
    <section
      aria-labelledby="search-title"
      className="relative overflow-hidden rounded-3xl bg-secondary/40 px-5 py-10 sm:px-10 sm:py-12"
    >
      <span
        aria-hidden="true"
        className="pointer-events-none absolute -top-24 right-0 size-80 rounded-full bg-primary/10 blur-3xl"
      />
      <span
        aria-hidden="true"
        className="pointer-events-none absolute -bottom-28 -left-12 size-72 rounded-full bg-primary/10 blur-3xl"
      />
      <div className="relative mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
        <div className="space-y-3">
          <p className="inline-flex items-center gap-2 rounded-full bg-card px-4 py-1.5 text-sm font-medium text-primary shadow-sm shadow-foreground/5">
            <span
              className="size-2 rounded-full bg-primary"
              aria-hidden="true"
            />
            Search the directory
          </p>
          <h1
            id="search-title"
            className="text-3xl font-medium tracking-tight text-foreground sm:text-4xl"
          >
            Find care across SwasthoLink
          </h1>
          <p className="text-base text-muted-foreground sm:text-lg">
            Search professionals, organizations, specialties, services, tests
            and packages in one place.
          </p>
        </div>
        <SearchForm q={q} category={category} size="large" />
        <div className="flex justify-center">
          <SearchCategoryTabs
            q={q}
            sort={sort}
            category={category}
            counts={counts}
          />
        </div>
      </div>
    </section>
  )
}
