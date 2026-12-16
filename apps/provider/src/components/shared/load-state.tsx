"use client"

import { ApiError } from "@swastholink/api-client"
import type { OffsetPage } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { UseQueryResult } from "@tanstack/react-query"
import type { ReactNode } from "react"

function explain(error: Error) {
  if (!(error instanceof ApiError)) return "The data could not be loaded."
  if (error.status === 404) return "This was not found, or it is not shared."
  return error.message
}

/** Loading and error states for a query; the children get the loaded data. */
export function LoadState<T>({
  query,
  children,
}: {
  readonly query: UseQueryResult<T>
  readonly children: (data: T) => ReactNode
}) {
  if (query.isPending)
    return (
      <div role="status" aria-label="Loading" className="p-5">
        <Skeleton className="h-32 w-full rounded-xl" />
      </div>
    )
  // Access can end at any time, so older data is not shown beside an error.
  if (query.isError)
    return (
      <ErrorState
        description={explain(query.error)}
        onRetry={() => void query.refetch()}
        className="m-5"
      />
    )
  return children(query.data)
}

/** Loading, error, empty and paging for a list. */
export function ListState<T extends { readonly id: string }>({
  query,
  empty,
  onPageChange,
  children,
}: {
  readonly query: UseQueryResult<OffsetPage<T>>
  readonly empty: ReactNode
  readonly onPageChange: (page: number) => void
  readonly children: (item: T) => ReactNode
}) {
  return (
    <LoadState query={query}>
      {({ data, meta }) => {
        if (meta.total === 0) return empty
        const pages = Math.ceil(meta.total / meta.perPage)
        return (
          <>
            <ul className="divide-y divide-border">
              {data.map((item) => (
                <li key={item.id} className="p-5">
                  {children(item)}
                </li>
              ))}
            </ul>
            <nav
              aria-label="Pages"
              className="flex items-center justify-between gap-3 border-t p-4 text-sm text-muted-foreground"
            >
              <span>
                Page {meta.page} of {pages}, {meta.total} in total
              </span>
              <span className="flex gap-2">
                <Button
                  size="sm"
                  variant="outline"
                  disabled={meta.page <= 1}
                  onClick={() => onPageChange(meta.page - 1)}
                >
                  Previous
                </Button>
                <Button
                  size="sm"
                  variant="outline"
                  disabled={meta.page >= pages}
                  onClick={() => onPageChange(meta.page + 1)}
                >
                  Next
                </Button>
              </span>
            </nav>
          </>
        )
      }}
    </LoadState>
  )
}
