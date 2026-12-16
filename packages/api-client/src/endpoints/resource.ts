import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type { OffsetPage, PagePaginationParams } from "@swastholink/contracts"
import type { Transport } from "../transport/fetch"

type Filters = Record<string, string | undefined>

/** The path of one record, checked so an id cannot change the address. */
export function resourcePath(basePath: string, id: string): string {
  return `${basePath}/${encodeURIComponent(assertIdentifier(id))}`
}

/** The list and read calls every module shares. */
export function createResourceReader<
  TRow,
  TFilters extends Filters = Record<never, never>,
>(transport: Transport, basePath: string) {
  return {
    list(
      ...[params]: Record<never, never> extends TFilters
        ? [params?: PagePaginationParams & TFilters]
        : [params: PagePaginationParams & TFilters]
    ): Promise<OffsetPage<TRow>> {
      return transport.get<OffsetPage<TRow>>(basePath, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
      })
    },

    getById(id: string): Promise<TRow> {
      return transport.get<TRow>(resourcePath(basePath, id))
    },
  }
}
