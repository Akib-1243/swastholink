import type { DiscoveryResponse } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import Link from "next/link"
import { routes } from "@/config/routes"
import { DirectoryPagination, directoryHref, type SearchParams } from "@/features/public-directory"
import { SEARCH_PAGE_SIZE, searchDirectory } from "../api/search-directory"
import { parseSearchQuery } from "../schemas/search-query"
import { categoryInfo, searchCategories } from "../utils/search-categories"
import { SearchCategoryTabs } from "./search-category-tabs"
import { SearchForm } from "./search-form"
import { SearchResultCard } from "./search-result-card"

/** `/search`: form, category tabs, results, pages. Location filters wait for a Laravel filter. */
export async function SearchResults({ searchParams }: { readonly searchParams: SearchParams }) {
  const query = parseSearchQuery(searchParams)
  const pageHref = (page: number) =>
    directoryHref(routes.discovery.search, { q: query.q, category: query.category, sort: query.sort, page })

  const result: DiscoveryResponse | null = await searchDirectory(query).catch(() => null)
  const pages = result ? Math.max(1, Math.ceil(result.meta.total / Math.max(1, result.meta.perPage || SEARCH_PAGE_SIZE))) : 1
  const scope = query.category ? categoryInfo(query.category).label.toLowerCase() : "all categories"

  return (
    <div className="space-y-8">
      <section
        aria-label="Search public healthcare listings"
        className="space-y-5 rounded-3xl border border-primary/10 bg-secondary/30 p-5 shadow-sm sm:p-8"
      >
        <SearchForm q={query.q} category={query.category} size="large" />
        <SearchCategoryTabs q={query.q} sort={query.sort} category={query.category} />
      </section>
      {result === null ? (
        <>
          <ErrorState title="Search is not answering" description="Results could not be loaded right now. Try again in a moment." />
          <ButtonLink variant="outline" href={pageHref(query.page)}>
            Try again
          </ButtonLink>
        </>
      ) : result.data.length === 0 ? (
        <EmptyState
          icon="search"
          title={query.q ? `No results for “${query.q}”` : "Nothing to show yet"}
          description="Try a shorter word, or browse a directory."
          action={
            <ul className="flex flex-wrap justify-center gap-2">
              {searchCategories.map((entry) => (
                <li key={entry.value}>
                  <Link className="text-sm text-primary underline-offset-4 hover:underline" href={`/${entry.value}`}>
                    {entry.label}
                  </Link>
                </li>
              ))}
            </ul>
          }
        />
      ) : (
        <>
          <p className="text-sm text-muted-foreground" aria-live="polite">
            {result.meta.total === 1 ? "1 result" : `${result.meta.total} results`}
            {query.q ? ` for “${query.q}”` : ""} in {scope}
          </p>
          <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {result.data.map((item) => (
              <li key={`${item.category}-${item.id}`} className="min-w-0">
                <SearchResultCard item={item} />
              </li>
            ))}
          </ul>
          <DirectoryPagination page={query.page} pages={pages} pageHref={pageHref} label="Search result pages" />
        </>
      )}
    </div>
  )
}
