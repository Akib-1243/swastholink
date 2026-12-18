import "server-only"
import type { DiscoveryAvailability, DiscoverySort, ProfessionCode } from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface ProfessionalQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
  readonly profession?: ProfessionCode
  readonly specialty?: string
  readonly available?: DiscoveryAvailability
}

export async function getProfessionals(query: ProfessionalQuery) {
  return (await createDiscoveryClient()).professionals(query)
}

export async function getProfessional(profession: ProfessionCode, slug: string) {
  return (await createDiscoveryClient()).professional(profession, slug)
}

/** Specialty choices for the filter: the first 50 by name. */
export async function getSpecialtyOptions() {
  const page = await (await createDiscoveryClient()).specialties({ perPage: 50, sort: "name" })
  return page.data.map(({ slug, name }) => ({ value: slug, label: name }))
}
