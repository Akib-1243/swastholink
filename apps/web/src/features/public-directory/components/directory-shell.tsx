import type { OffsetPage } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import type { ReactNode } from "react"
import { parseDirectoryQuery } from "../schemas/directory-filters"
import type { DirectoryFilterField, DirectoryQuery, SearchParams } from "../types/directory-query"
import { directoryHref } from "../utils/directory-options"
import { DirectoryFilters } from "./directory-filters"
import { DirectoryPagination } from "./directory-pagination"

/**
 * Frame of every directory list: filters, result grid, pages, and the
 * empty and error states. A category gives the read and the card.
 */
export async function DirectoryShell<T>({
  searchParams,
  href,
  label,
  fields,
  fixed = {},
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
  readonly fixed?: Partial<Pick<DirectoryQuery, "profession" | "organizationType">>
  readonly load: (query: DirectoryQuery) => Promise<OffsetPage<T>>
  readonly renderItem: (item: T) => ReactNode
  readonly itemKey: (item: T) => string
  /** Shown above the filters, such as profession links. */
  readonly intro?: ReactNode
}) {
  const query = { ...parseDirectoryQuery(searchParams), ...fixed }
  const current = (page: number) =>
    directoryHref(href, {
      q: query.q,
      sort: query.sort,
      specialty: query.specialty,
      district: query.district,
      profession: fixed.profession ? undefined : query.profession,
      organizationType: fixed.organizationType ? undefined : query.organizationType,
      page,
    })

  const result: OffsetPage<T> | null = await load(query).catch(() => null)

  const pages = result ? Math.max(1, Math.ceil(result.meta.total / Math.max(1, result.meta.perPage))) : 1
  const filtered = Boolean(query.q || query.specialty || query.district || (!fixed.profession && query.profession) || (!fixed.organizationType && query.organizationType))

  return (
    <div className="space-y-6">
      {intro}
      <DirectoryFilters href={href} label={label} query={query} fields={fields} />
      {result === null ? (
        <ErrorState
          title={`The ${label} could not be loaded`}
          description="The directory is not answering right now. Try again in a moment."
         
        />
      ) : result.data.length === 0 ? (
        <EmptyState
          icon="search"
          title={filtered ? "No matches" : `No ${label} yet`}
          description={filtered ? "Try another search term or clear the filters." : `Published ${label} will appear here.`}
          action={filtered ? <ButtonLink variant="outline" href={href}>Clear filters</ButtonLink> : undefined}
        />
      ) : (
        <>
          <p className="text-sm text-muted-foreground" aria-live="polite">
            {result.meta.total === 1 ? "1 result" : `${result.meta.total} results`}
            {query.q ? ` for “${query.q}”` : ""}
          </p>
          <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {result.data.map((item) => (
              <li key={itemKey(item)} className="min-w-0">
                {renderItem(item)}
              </li>
            ))}
          </ul>
        </>
      )}
      {result === null ? (
        <ButtonLink variant="outline" href={current(query.page)}>
          Try again
        </ButtonLink>
      ) : (
        <DirectoryPagination page={query.page} pages={pages} pageHref={current} label={`${label} pages`} />
      )}
    </div>
  )
}
