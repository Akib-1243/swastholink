import "server-only"
import type { DiscoverySort } from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface PackageQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
}

export async function getPackages(query: PackageQuery) {
  return (await createDiscoveryClient()).packages(query)
}

export async function getPackage(slug: string) {
  return (await createDiscoveryClient()).package(slug)
}
