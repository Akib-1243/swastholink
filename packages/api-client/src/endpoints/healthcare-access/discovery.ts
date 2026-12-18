import {
  clampPageSize,
  parseDiscoveryResponse,
  type DiscoveryAvailability,
  type DiscoveryQuery,
  type DiscoveryResponse,
  type DiscoverySort,
  type HealthcareOrganizationType,
  type OffsetPage,
  type PagePaginationParams,
  type ProfessionCode,
  type PublicOrganization,
  type PublicPackage,
  type PublicProfessional,
  type PublicProfessionalDetail,
  type PublicService,
  type PublicSpecialty,
  type PublicTest,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BASE_PATH = "/api/v1/discovery"

/** Lists other than professionals accept `soonest` and fall back to name order. */
type ListParams = PagePaginationParams & Pick<DiscoveryQuery, "q"> & { sort?: DiscoverySort }

/** Public, read-only lists. No sign-in is needed. */
export function createHealthcareDiscoveryEndpoints(transport: Transport) {
  function list<T>(category: string, params: ListParams) {
    return transport.get<OffsetPage<T>>(`${BASE_PATH}/${category}`, {
      query: { ...params, perPage: clampPageSize(params.perPage) },
    })
  }
  function entry<T>(...parts: string[]) {
    return transport.get<T>(
      [BASE_PATH, ...parts.map(encodeURIComponent)].join("/")
    )
  }

  return {
    search(
      query: DiscoveryQuery = {},
      options: Omit<
        TransportRequestOptions<DiscoveryResponse>,
        "query" | "validate"
      > = {}
    ): Promise<DiscoveryResponse> {
      return transport.get<DiscoveryResponse>(BASE_PATH, {
        ...options,
        query: { ...query, perPage: clampPageSize(query.perPage) },
        validate: parseDiscoveryResponse,
      })
    },

    professionals: (
      params: ListParams & {
        profession?: ProfessionCode
        specialty?: string
        available?: DiscoveryAvailability
      } = {}
    ) => list<PublicProfessional>("professionals", params),
    professional: (profession: string, slug: string) =>
      entry<PublicProfessionalDetail>("professionals", profession, slug),

    organizations: (
      params: ListParams & {
        organizationType?: HealthcareOrganizationType
        district?: string
      } = {}
    ) => list<PublicOrganization>("organizations", params),
    organization: (organizationType: string, slug: string) =>
      entry<PublicOrganization>("organizations", organizationType, slug),

    specialties: (params: ListParams = {}) =>
      list<PublicSpecialty>("specialties", params),
    specialty: (slug: string) => entry<PublicSpecialty>("specialties", slug),

    services: (params: ListParams = {}) =>
      list<PublicService>("services", params),
    service: (slug: string) => entry<PublicService>("services", slug),

    tests: (params: ListParams = {}) => list<PublicTest>("tests", params),
    test: (slug: string) => entry<PublicTest>("tests", slug),

    packages: (params: ListParams = {}) =>
      list<PublicPackage>("packages", params),
    package: (slug: string) => entry<PublicPackage>("packages", slug),
  }
}
