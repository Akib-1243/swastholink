import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  CatalogEntry,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../transport/fetch"

/** Specialties, services and tests are separate lists with the same operations. */
export function createCatalogEndpoints<
  TEntry extends CatalogEntry,
  TDetails extends object = object,
>(transport: Transport, basePath: string) {
  const path = (id: string) =>
    `${basePath}/${encodeURIComponent(assertIdentifier(id))}`

  return {
    list(
      params: PagePaginationParams & {
        search?: string
        status?: CatalogEntry["status"]
      } = {}
    ): Promise<OffsetPage<TEntry>> {
      return transport.get<OffsetPage<TEntry>>(basePath, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<TEntry> {
      return transport.get<TEntry>(path(id))
    },

    create(
      body: { code: string; name: string; slug?: string } & Partial<TDetails>
    ): Promise<TEntry> {
      return transport.post<TEntry>(basePath, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        code?: string
        name?: string
        slug?: string
        status?: CatalogEntry["status"]
        version: number
      } & Partial<TDetails>
    ): Promise<TEntry> {
      return transport.patch<TEntry>(path(id), { body })
    },
  }
}
