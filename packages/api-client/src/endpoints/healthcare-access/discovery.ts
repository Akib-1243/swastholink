import {
  clampPageSize,
  parseDiscoveryResponse,
  type DiscoveryAvailability,
  type DiscoveryQuery,
  type DiscoveryResponse,
  type DiscoverySort,
  type PublicVisitMode,
  type HealthcareOrganizationType,
  type OffsetPage,
  type PagePaginationParams,
  type ProfessionCode,
  type PublicOrganization,
  type PublicArticle,
  type PublicArticleCategory,
  type PublicContentPage,
  type PublicContentPageType,
  type PublicJobOpening,
  type PublicPackage,
  type PublicProfessional,
  type PublicProfessionalDetail,
  type PublicService,
  type PublicSpecialty,
  type PublicTest,
  type PublicTestKind,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BASE_PATH = "/api/v1/discovery"

/** Lists other than professionals accept `soonest` and fall back to name order. */
type ListParams = PagePaginationParams &
  Pick<DiscoveryQuery, "q"> & { sort?: DiscoverySort }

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
        visitMode?: PublicVisitMode
        gender?: "female" | "male"
        /** Highest fee in whole taka. */
        feeMax?: number
        district?: string
      } = {}
    ) => list<PublicProfessional>("professionals", params),
    professional: (profession: string, slug: string) =>
      entry<PublicProfessionalDetail>("professionals", profession, slug),

    organizations: (
      params: ListParams & {
        organizationType?: HealthcareOrganizationType
        district?: string
        emergency?: boolean
        openNow?: boolean
        /** The visitor's point, sent only after they ask for places near them. */
        lat?: number
        lng?: number
      } = {}
    ) =>
      // Laravel reads yes/no filters as 1 or 0, not as "true".
      list<PublicOrganization>("organizations", {
        ...params,
        emergency: params.emergency ? 1 : undefined,
        openNow: params.openNow ? 1 : undefined,
      } as ListParams),
    organization: (organizationType: string, slug: string) =>
      entry<PublicOrganization>("organizations", organizationType, slug),

    specialties: (params: ListParams = {}) =>
      list<PublicSpecialty>("specialties", params),
    specialty: (slug: string) => entry<PublicSpecialty>("specialties", slug),

    services: (params: ListParams & { delivery?: PublicVisitMode } = {}) =>
      list<PublicService>("services", params),
    service: (slug: string) => entry<PublicService>("services", slug),

    tests: (
      params: ListParams & {
        kind?: PublicTestKind
        homeCollection?: boolean
      } = {}
    ) =>
      list<PublicTest>("tests", {
        ...params,
        homeCollection: params.homeCollection ? 1 : undefined,
      } as ListParams),
    test: (slug: string) => entry<PublicTest>("tests", slug),

    packages: (
      params: ListParams & {
        gender?: "female" | "male"
        /** Packages suitable for this age. */
        age?: number
        homeCollection?: boolean
      } = {}
    ) =>
      list<PublicPackage>("packages", {
        ...params,
        homeCollection: params.homeCollection ? 1 : undefined,
      } as ListParams),
    package: (slug: string) => entry<PublicPackage>("packages", slug),

    /** Published news and health articles, newest first. */
    articles: (
      params: PagePaginationParams &
        Pick<DiscoveryQuery, "q"> & {
          category?: PublicArticleCategory
          specialty?: string
        } = {}
    ) => list<PublicArticle>("articles", params),
    article: (slug: string) => entry<PublicArticle>("articles", slug),

    /** Published help, FAQ, legal and partner pages, in the order staff set. */
    pages: (
      params: PagePaginationParams &
        Pick<DiscoveryQuery, "q"> & { pageType?: PublicContentPageType } = {}
    ) => list<PublicContentPage>("pages", params),
    page: (slug: string) => entry<PublicContentPage>("pages", slug),

    /** Open jobs whose closing day has not passed. */
    jobOpenings: (params: PagePaginationParams = {}) =>
      list<PublicJobOpening>("job-openings", params),
    jobOpening: (slug: string) => entry<PublicJobOpening>("job-openings", slug),
  }
}
