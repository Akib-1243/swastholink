import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  HealthcarePackage,
  Money,
  OffsetPage,
  PackageGenderRule,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/healthcare-packages"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/** Exactly one service or one test. */
export type PackageItemInput = { quantity?: number } & (
  { serviceId: string; testId?: never } | { testId: string; serviceId?: never }
)

/** Who the package suits and how it is sold; every field is optional. */
export type PackageDetailsInput = {
  summary?: string | null
  description?: string | null
  compareAt?: Money | null
  genderRule?: PackageGenderRule
  ageMinYears?: number | null
  ageMaxYears?: number | null
  validityDays?: number | null
  homeCollection?: boolean
}

export function createHealthcarePackagesEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        workspaceId?: string
        publicationStatus?: HealthcarePackage["publicationStatus"]
      } = {}
    ): Promise<OffsetPage<HealthcarePackage>> {
      return transport.get<OffsetPage<HealthcarePackage>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<HealthcarePackage> {
      return transport.get<HealthcarePackage>(path(id))
    },

    create(
      body: {
        workspaceId: string
        name: string
        price?: Money | null
        items: readonly PackageItemInput[]
      } & PackageDetailsInput
    ): Promise<HealthcarePackage> {
      return transport.post<HealthcarePackage>(BASE_PATH, { body })
    },

    /** `items` replaces the whole list. Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        name?: string
        price?: Money | null
        items?: readonly PackageItemInput[]
        publicationStatus?: "draft" | "published"
        version: number
      } & PackageDetailsInput
    ): Promise<HealthcarePackage> {
      return transport.patch<HealthcarePackage>(path(id), { body })
    },

    /** Hides the package for good; it stays for orders and audits. */
    archive(id: string, version: number): Promise<HealthcarePackage> {
      return transport.post<HealthcarePackage>(`${path(id)}/archive`, {
        body: { version },
      })
    },

    /** Deletes a draft that was never published and that nothing uses. */
    deleteDraft(id: string, version: number): Promise<void> {
      return transport.delete<void>(path(id), { body: { version } })
    },
  }
}
