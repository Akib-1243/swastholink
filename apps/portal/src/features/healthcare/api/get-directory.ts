import "server-only"
import type {
  OffsetPage,
  PublicOrganization,
  PublicProfessional,
  PublicService,
  PublicSpecialty,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { DISCOVERY_PER_PAGE } from "../utils/discovery-display"

export type DiscoveryResult =
  | {
      readonly status: "ok"
      readonly professionals: OffsetPage<PublicProfessional>
      readonly organizations: OffsetPage<PublicOrganization>
      readonly specialties: OffsetPage<PublicSpecialty>
      readonly services: OffsetPage<PublicService>
    }
  | { readonly status: "error" }

/**
 * The public directory. These lists need no sign-in, but a signed-in patient
 * is what the booking flow needs, so the page still asks for one.
 */
export async function getDirectory(params: {
  q?: string
  page: number
}): Promise<DiscoveryResult> {
  try {
    const client = await createServerApiClient()
    const query = {
      q: params.q,
      page: params.page,
      perPage: DISCOVERY_PER_PAGE,
    }

    const [professionals, organizations, specialties, services] =
      await Promise.all([
        client.healthcareAccess.discovery.professionals(query),
        client.healthcareAccess.discovery.organizations(query),
        client.healthcareAccess.discovery.specialties(query),
        client.healthcareAccess.discovery.services(query),
      ])

    return {
      status: "ok",
      professionals,
      organizations,
      specialties,
      services,
    }
  } catch {
    return { status: "error" }
  }
}
