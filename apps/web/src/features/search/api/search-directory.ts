import "server-only"
import { createDiscoveryClient } from "@/lib/api/server"
import type { SearchQuery } from "../types/search-query"

export const SEARCH_PAGE_SIZE = 20

export async function searchDirectory(query: SearchQuery) {
  return (await createDiscoveryClient()).search({ ...query, perPage: SEARCH_PAGE_SIZE })
}
