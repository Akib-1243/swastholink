import "server-only"
import type { DiscoverySort } from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface ServiceQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
}

export async function getServices(query: ServiceQuery) {
  return (await createDiscoveryClient()).services(query)
}

export async function getService(slug: string) {
  return (await createDiscoveryClient()).service(slug)
}
