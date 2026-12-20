import "server-only"
import { createDiscoveryClient } from "@/lib/api/server"
import { discoveryCategories } from "@swastholink/contracts"
import type { SearchQuery } from "../types/search-query"

export const SEARCH_PAGE_SIZE = 20

export const SEARCH_GROUP_SIZE = 3

export async function searchDirectory(query: SearchQuery) {
  return (await createDiscoveryClient()).search({
    ...query,
    perPage: SEARCH_PAGE_SIZE,
  })
}

/**
 * "All" results: the first few matches and the match count of every
 * category, one request per category. A category that fails is left out.
 */
export async function searchGrouped(query: Pick<SearchQuery, "q" | "sort">) {
  const client = await createDiscoveryClient()
  const groups = await Promise.all(
    discoveryCategories.map((category) =>
      client
        .search({
          q: query.q,
          sort: query.sort,
          category,
          perPage: SEARCH_GROUP_SIZE,
        })
        .then((page) => ({
          category,
          items: page.data,
          total: page.meta.total,
        }))
        .catch(() => null)
    )
  )
  const answered = groups.filter((group) => group !== null)
  return answered.length === 0 ? null : answered
}

export type SearchGroup = NonNullable<
  Awaited<ReturnType<typeof searchGrouped>>
>[number]
