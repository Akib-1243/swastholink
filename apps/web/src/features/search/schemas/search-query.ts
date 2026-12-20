import {
  discoveryCategories,
  type DiscoveryCategory,
} from "@swastholink/contracts"
import { z } from "zod"
import type { SearchQuery } from "../types/search-query"

const single = z.preprocess(
  (value) => (typeof value === "string" ? value : undefined),
  z.string().optional()
)

/** The search address, checked. Bad values fall back to defaults instead of failing. */
export const searchQuerySchema = z.object({
  q: single.transform((value) => value?.trim().slice(0, 100) || undefined),
  category: single.transform((value) =>
    (discoveryCategories as readonly string[]).includes(value ?? "")
      ? (value as DiscoveryCategory)
      : undefined
  ),
  sort: single.transform(
    (value) => (value === "-name" ? "-name" : "name") as "name" | "-name"
  ),
  page: single.transform((value) => {
    const page = value && /^\d{1,6}$/.test(value) ? Number(value) : 1
    return page > 0 ? page : 1
  }),
})

export function parseSearchQuery(
  input: Readonly<Record<string, unknown>>
): SearchQuery {
  return searchQuerySchema.parse(input)
}
