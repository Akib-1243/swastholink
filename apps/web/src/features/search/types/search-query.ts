import type { DiscoveryCategory } from "@swastholink/contracts"

export interface SearchQuery {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort: "name" | "-name"
  readonly page: number
}
