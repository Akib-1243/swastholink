import {
  Pagination,
  PaginationContent,
  PaginationItem,
  PaginationNext,
  PaginationPrevious,
} from "@swastholink/ui/components/pagination"

/** Previous, "Page N of M", next. Hidden when everything fits on one page. */
export function DirectoryPagination({
  page,
  pages,
  pageHref,
  label = "Pages",
}: {
  readonly page: number
  readonly pages: number
  readonly pageHref: (page: number) => string
  readonly label?: string
}) {
  if (pages <= 1 && page <= 1) return null
  return (
    <Pagination aria-label={label}>
      <PaginationContent className="gap-3">
        {page > 1 ? (
          <PaginationItem>
            <PaginationPrevious href={pageHref(Math.min(page - 1, pages))} />
          </PaginationItem>
        ) : null}
        <PaginationItem>
          <span className="text-sm text-muted-foreground" aria-current="page">
            Page {page} of {pages}
          </span>
        </PaginationItem>
        {page < pages ? (
          <PaginationItem>
            <PaginationNext href={pageHref(page + 1)} />
          </PaginationItem>
        ) : null}
      </PaginationContent>
    </Pagination>
  )
}
