import "server-only"
import { createDiscoveryClient } from "@/lib/api/server"

export interface TestQuery {
  readonly q?: string
  readonly sort?: "name" | "-name"
  readonly page?: number
  readonly perPage?: number
}

export async function getTests(query: TestQuery) {
  return (await createDiscoveryClient()).tests(query)
}

export async function getTest(slug: string) {
  return (await createDiscoveryClient()).test(slug)
}
