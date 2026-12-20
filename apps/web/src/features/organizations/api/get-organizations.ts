import "server-only"
import type {
  DiscoverySort,
  HealthcareOrganizationType,
} from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

export interface OrganizationQuery {
  readonly q?: string
  readonly sort?: DiscoverySort
  readonly page?: number
  readonly perPage?: number
  readonly organizationType?: HealthcareOrganizationType
  readonly district?: string
  readonly emergency?: boolean
  readonly openNow?: boolean
  readonly lat?: number
  readonly lng?: number
}

export async function getOrganizations(query: OrganizationQuery) {
  return (await createDiscoveryClient()).organizations(query)
}

export async function getOrganization(
  organizationType: HealthcareOrganizationType,
  slug: string
) {
  return (await createDiscoveryClient()).organization(organizationType, slug)
}
