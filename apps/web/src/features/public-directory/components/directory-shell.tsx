import type { OffsetPage } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { cn } from "@swastholink/ui/lib/utils"
import type { ReactNode } from "react"
import { parseDirectoryQuery } from "../schemas/directory-filters"
import type {
  DirectoryFilterField,
  DirectoryQuery,
  DirectorySortOption,
  SearchParams,
} from "../types/directory-query"
import { directoryHref, sortOptions } from "../utils/directory-options"
import { ActiveFilterChips } from "./active-filter-chips"
import { DirectoryFacets } from "./directory-facets"
import { DirectoryFilterSheet } from "./directory-filter-sheet"
import { DirectoryPagination } from "./directory-pagination"
import { DirectoryToolbar } from "./directory-toolbar"

type Fixed = Partial<
  Pick<DirectoryQuery, "profession" | "organizationType" | "specialty">
>

/**
 * Frame of every directory list: search box, a filter panel at the side (a
 * drawer on phones), filters in use as chips, a toolbar with count, sort and
 * grid or list view, the results, pages, and the empty and error states.
 * A category gives the read, the card and its own filters.
 */
export async function DirectoryShell<T>({
  searchParams,
  href,
  label,
  fields = [],
  fixed = {},
  sorts = sortOptions,
  load,
  renderItem,
  itemKey,
  intro,
}: {
  readonly searchParams: SearchParams
  readonly href: string
  /** Plural noun, such as "professionals". */
  readonly label: string
  readonly fields?: readonly DirectoryFilterField[]
  /** Filters taken from the page address, such as the profession. */
  readonly fixed?: Fixed
  readonly sorts?: readonly DirectorySortOption[]
  readonly load: (query: DirectoryQuery) => Promise<OffsetPage<T>>
  /** `view` lets a card draw itself as a grid tile or a list row. */
  readonly renderItem: (item: T, view: DirectoryQuery["view"]) => ReactNode
  readonly itemKey: (item: T) => string
  /** Shown above the search box, such as profession links. */
  readonly intro?: ReactNode
}) {
  const parsed = parseDirectoryQuery(searchParams)
  const sort = sorts.some((option) => option.value === parsed.sort)
    ? parsed.sort
    : "name"
  /** What the address holds besides the page path; fixed filters live in the path. */
  const carried: DirectoryQuery = { ...parsed, sort }
  const query: DirectoryQuery = { ...carried, ...fixed }
  const own = (values: Partial<DirectoryQuery>) => {
    const next: Record<string, string | number | undefined> = {
      q: query.q,
      sort: query.sort,
      view: query.view,
      page: 1,
    }
    for (const field of fields) next[field.name] = query[field.name]
    // A point the visitor chose to share stays while they page or change the view.
    if (query.lat && query.lng)
      Object.assign(next, { lat: query.lat, lng: query.lng })
    return directoryHref(href, { ...next, ...values })
  }

  const result: OffsetPage<T> | null = await load(query).catch(() => null)
  const pages = result
    ? Math.max(
        1,
        Math.ceil(result.meta.total / Math.max(1, result.meta.perPage))
      )
    : 1
  const active =
    (query.q ? 1 : 0) + fields.filter((field) => query[field.name]).length

  const panel = (instant: boolean, id: string) => (
    <DirectoryFacets
      href={href}
      label={label}
      query={carried}
      fields={fields}
      instant={instant}
      id={id}
    />
  )

  return (
    <div className="space-y-8">
      {intro}
      <div
        className={cn(
          "grid gap-6",
          fields.length > 0 && "lg:grid-cols-[17rem_minmax(0,1fr)] lg:gap-8"
        )}
      >
        {fields.length > 0 ? (
          <aside aria-label={`Filter ${label}`} className="hidden lg:block">
            <div className="sticky top-24 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5">
              {panel(true, "side")}
            </div>
          </aside>
        ) : null}
        <div className="min-w-0 space-y-4">
          <DirectoryToolbar
            href={href}
            query={carried}
            total={result?.meta.total ?? null}
            sorts={sorts}
            viewHref={(view) => own({ view, page: query.page })}
            filterButton={
              fields.length > 0 ? (
                <DirectoryFilterSheet label={label} active={active}>
                  {panel(false, "sheet")}
                </DirectoryFilterSheet>
              ) : null
            }
          />
          <ActiveFilterChips href={href} query={query} fields={fields} />
          {result === null ? (
            <>
              <ErrorState
                title={`The ${label} could not be loaded`}
                description="The directory is not answering right now. Try again in a moment."
              />
              <ButtonLink variant="outline" href={own({ page: query.page })}>
                Try again
              </ButtonLink>
            </>
          ) : result.data.length === 0 ? (
            <EmptyState
              icon="search"
              title={active > 0 ? "No matches" : `No ${label} yet`}
              description={
                active > 0
                  ? "Try a shorter search, remove a filter, or clear them all."
                  : `Published ${label} will appear here.`
              }
              action={
                active > 0 ? (
                  <ButtonLink
                    variant="outline"
                    href={directoryHref(href, { view: query.view })}
                  >
                    Clear filters
                  </ButtonLink>
                ) : undefined
              }
            />
          ) : (
            <>
              <MotionList
                as="ul"
                className={cn(
                  "grid gap-4",
                  query.view === "grid"
                    ? fields.length > 0
                      ? "sm:grid-cols-2 xl:grid-cols-3"
                      : "sm:grid-cols-2 lg:grid-cols-3"
                    : "grid-cols-1"
                )}
              >
                {result.data.map((item) => (
                  <MotionItem key={itemKey(item)} as="li" className="h-full">
                    {renderItem(item, query.view)}
                  </MotionItem>
                ))}
              </MotionList>
              <DirectoryPagination
                page={query.page}
                pages={pages}
                pageHref={(page) => own({ page })}
                label={`${label} pages`}
              />
            </>
          )}
        </div>
      </div>
    </div>
  )
}
