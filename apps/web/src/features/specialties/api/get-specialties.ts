import "server-only"
import type { DiscoverySort } from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface SpecialtyQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
}

export async function getSpecialties(query: SpecialtyQuery) {
  return (await createDiscoveryClient()).specialties(query)
}

/** The specialty and the first professionals who practise it. */
export async function getSpecialty(slug: string) {
  const api = await createDiscoveryClient()
  const specialty = await api.specialty(slug)
  const professionals = await api
    .professionals({ specialty: specialty.slug, perPage: 12, sort: "name" })
    .catch(() => null)
  return { specialty, professionals }
}
