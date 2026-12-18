import type { OffsetPage } from "./account"
import type { HealthcarePackage } from "./healthcare-access"
import type {
  HealthcareOrganizationType,
  ProfessionCode,
} from "./healthcare-network"

export const discoveryCategories = [
  "professionals",
  "organizations",
  "specialties",
  "services",
  "tests",
  "packages",
] as const

export type DiscoveryCategory = (typeof discoveryCategories)[number]

export interface DiscoveryQuery {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort?: "name" | "-name"
  readonly page?: number
  readonly perPage?: number
}

/** `type` is the profession or organization type that the page address needs. */
export interface DiscoveryItem {
  readonly id: string
  readonly category: DiscoveryCategory
  readonly type: string | null
  readonly slug: string
  readonly title: string
  readonly description: string | null
}

export type DiscoveryResponse = OffsetPage<DiscoveryItem>

export interface PublicProfessional {
  readonly id: string
  readonly name: string
  readonly professionCode: ProfessionCode
  readonly slug: string
  readonly specialties: readonly {
    readonly slug: string
    readonly name: string
  }[]
  /** Always true: only professionals with a valid credential are public. */
  readonly verified: boolean
  /** Earliest free time a patient could book, ISO 8601 UTC, or null. */
  readonly nextAvailableAt: string | null
}

/** The detail read adds the next free times, up to two weeks ahead. */
export interface PublicProfessionalDetail extends PublicProfessional {
  readonly availableTimes: readonly string[]
}

/** `soonest` orders professionals by their next free time; other lists sort by name. */
export type DiscoverySort = "name" | "-name" | "soonest"

export type DiscoveryAvailability = "today" | "week"

export interface PublicOrganization {
  readonly id: string
  readonly name: string
  readonly organizationType: HealthcareOrganizationType
  readonly slug: string
  readonly facilities: readonly {
    readonly name: string
    readonly city: string | null
    readonly district: string | null
    readonly address: string | null
  }[]
}

export interface PublicSpecialty {
  readonly id: string
  readonly name: string
  readonly slug: string
}

export interface PublicService extends PublicSpecialty {
  readonly description: string | null
}

export interface PublicTest extends PublicSpecialty {
  readonly specimenType: string | null
}

export type PublicPackage = Omit<
  HealthcarePackage,
  "workspaceId" | "publicationStatus" | "version"
>

export function isDiscoveryCategory(
  value: unknown
): value is DiscoveryCategory {
  return (
    typeof value === "string" &&
    (discoveryCategories as readonly string[]).includes(value)
  )
}

function isRecord(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null
}

function isTextOrNull(value: unknown): value is string | null {
  return value === null || typeof value === "string"
}

export function parseDiscoveryResponse(value: unknown): DiscoveryResponse {
  if (!isRecord(value) || !Array.isArray(value.data) || !isRecord(value.meta)) {
    throw new Error("Invalid discovery response")
  }
  const { page, perPage, total } = value.meta
  if (
    typeof page !== "number" ||
    typeof perPage !== "number" ||
    typeof total !== "number"
  ) {
    throw new Error("Invalid discovery page")
  }
  const data = value.data.map((item: unknown): DiscoveryItem => {
    if (
      !isRecord(item) ||
      typeof item.id !== "string" ||
      !isDiscoveryCategory(item.category) ||
      typeof item.slug !== "string" ||
      typeof item.title !== "string" ||
      !isTextOrNull(item.type) ||
      !isTextOrNull(item.description)
    ) {
      throw new Error("Malformed discovery item")
    }
    return {
      id: item.id,
      category: item.category,
      type: item.type,
      slug: item.slug,
      title: item.title,
      description: item.description,
    }
  })

  return { data, meta: { page, perPage, total } }
}
