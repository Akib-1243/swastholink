import "server-only"
import type { DiscoverySort, PublicTestKind } from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface TestQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
  readonly kind?: PublicTestKind
  readonly homeCollection?: boolean
}

export async function getTests(query: TestQuery) {
  return (await createDiscoveryClient()).tests(query)
}

export async function getTest(slug: string) {
  return (await createDiscoveryClient()).test(slug)
}
