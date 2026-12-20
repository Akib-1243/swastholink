import type { DiscoveryResponse } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import {
  DirectoryPagination,
  type SearchParams,
} from "@/features/public-directory"
import {
  SEARCH_PAGE_SIZE,
  searchDirectory,
  searchGrouped,
} from "../api/search-directory"
import { parseSearchQuery } from "../schemas/search-query"
import { categoryInfo, searchHref } from "../utils/search-categories"
import { SearchEmpty } from "./search-empty"
import { SearchGroups } from "./search-groups"
import { SearchHero } from "./search-hero"
import { SearchResultCard } from "./search-result-card"
import { SearchToolbar } from "./search-toolbar"

/**
 * `/search`: a centred hero with the search pill and category tabs, then the
 * results with their count, sort, staggered cards and pages. Location filters
 * wait for a Laravel filter.
 */
export async function SearchResults({
  searchParams,
}: {
  readonly searchParams: SearchParams
}) {
  const query = parseSearchQuery(searchParams)
  if (!query.category) return <GroupedResults q={query.q} sort={query.sort} />
  const pageHref = (page: number) =>
    searchHref({
      q: query.q,
      category: query.category,
      sort: query.sort,
      page,
    })

  const result: DiscoveryResponse | null = await searchDirectory(query).catch(
    () => null
  )
  const pages = result
    ? Math.max(
        1,
        Math.ceil(
          result.meta.total /
            Math.max(1, result.meta.perPage || SEARCH_PAGE_SIZE)
        )
      )
    : 1
  const scope = query.category
    ? categoryInfo(query.category).label.toLowerCase()
    : "all categories"

  return (
    <div className="space-y-8">
      <SearchHero q={query.q} category={query.category} sort={query.sort} />
      {result === null ? (
        <div className="space-y-4">
          <ErrorState
            title="Search is not answering"
            description="Results could not be loaded right now. Try again in a moment."
          />
          <ButtonLink
            variant="outline"
            className="rounded-full"
            href={pageHref(query.page)}
          >
            Try again
          </ButtonLink>
        </div>
      ) : result.data.length === 0 ? (
        <SearchEmpty q={query.q} category={query.category} />
      ) : (
        <>
          <section aria-label="Search results" className="space-y-4">
            <SearchToolbar
              total={result.meta.total}
              q={query.q}
              category={query.category}
              sort={query.sort}
              scopeLabel={scope}
            />
            <MotionList
              as="ul"
              className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
            >
              {result.data.map((item) => (
                <MotionItem
                  key={`${item.category}-${item.id}`}
                  as="li"
                  className="h-full"
                >
                  <SearchResultCard item={item} />
                </MotionItem>
              ))}
            </MotionList>
          </section>
          <DirectoryPagination
            page={query.page}
            pages={pages}
            pageHref={pageHref}
            label="Search result pages"
          />
        </>
      )}
    </div>
  )
}

/** "All": a section per category with its count, linking to the full list. */
async function GroupedResults({
  q,
  sort,
}: {
  readonly q?: string
  readonly sort: "name" | "-name"
}) {
  const groups = await searchGrouped({ q, sort })
  const counts = Object.fromEntries(
    (groups ?? []).map((group) => [group.category, group.total])
  )
  const found = (groups ?? []).filter((group) => group.total > 0)
  return (
    <div className="space-y-8">
      <SearchHero q={q} sort={sort} counts={counts} />
      {groups === null ? (
        <div className="space-y-4">
          <ErrorState
            title="Search is not answering"
            description="Results could not be loaded right now. Try again in a moment."
          />
          <ButtonLink
            variant="outline"
            className="rounded-full"
            href={searchHref({ q, sort })}
          >
            Try again
          </ButtonLink>
        </div>
      ) : found.length === 0 ? (
        <SearchEmpty q={q} />
      ) : (
        <SearchGroups groups={found} q={q} sort={sort} />
      )}
    </div>
  )
}
