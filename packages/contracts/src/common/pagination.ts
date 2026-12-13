export const MAX_PAGE_SIZE = 100
export const DEFAULT_PAGE_SIZE = 20

export interface CursorPaginationParams {
  readonly cursor?: string
  readonly limit?: number
}

export interface PagePaginationParams {
  readonly page?: number
  readonly perPage?: number
}

export interface CursorPaginationMeta {
  readonly nextCursor: string | null
  readonly prevCursor: string | null
  readonly hasMore: boolean
  readonly limit: number
}

export interface PaginatedEnvelope<T> {
  readonly data: readonly T[]
  readonly meta: CursorPaginationMeta
}

export function clampPageSize(limit?: number): number {
  if (typeof limit !== "number" || !Number.isFinite(limit) || limit < 1) {
    return DEFAULT_PAGE_SIZE
  }
  return Math.min(Math.floor(limit), MAX_PAGE_SIZE)
}
