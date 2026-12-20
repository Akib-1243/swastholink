import type { OffsetPage } from "./account"
import type { HealthcarePackage, Money } from "./healthcare-access"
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
  /** Optional profile fields: null until the professional fills them in. */
  readonly bio: string | null
  readonly qualificationsSummary: string | null
  readonly practiceSinceYear: number | null
  /** Shown only when the professional chose to publish it. */
  readonly publicGender: string | null
  readonly photoUrl: string | null
  /** Language codes such as "bn" and "en". */
  readonly languages: readonly string[]
  /** The lowest published fee, or null when no plan has one. */
  readonly feeFrom: Money | null
  readonly visitModes: readonly PublicVisitMode[]
  /** Where and how they see patients, cheapest first. */
  readonly practices: readonly PublicPractice[]
}

export type PublicVisitMode = "in_person" | "video" | "home"

export interface PublicPractice {
  /** Null for a plan with no place, such as video visits. */
  readonly place: {
    readonly name: string
    readonly address: string | null
    readonly city: string | null
    readonly district: string | null
  } | null
  readonly visitMode: PublicVisitMode
  readonly fee: Money | null
  /** Fee for a follow-up visit, when the doctor set one. */
  readonly followUpFee: Money | null
}

/** The detail read adds the next free times, up to two weeks ahead. */
export interface PublicProfessionalDetail extends PublicProfessional {
  readonly availableTimes: readonly string[]
}

/** `soonest` orders professionals by their next free time, `nearest` orders organizations by distance from `lat`/`lng`; other lists sort by name. */
export type DiscoverySort = "name" | "-name" | "soonest" | "nearest"

export type DiscoveryAvailability = "today" | "week"

/** A catalog test with what reviewed providers offer for it, cheapest first. */
export interface PublicTestDetail {
  readonly id: string
  readonly name: string
  readonly slug: string
  readonly specimenType: string | null
  readonly isImaging: boolean
  readonly preparation: string | null
  readonly priceFrom: Money | null
  readonly fastestTurnaroundHours: number | null
  readonly homeCollection: boolean
  readonly offerings: readonly PublicTestOffering[]
}

export interface PublicTestOffering {
  readonly provider: {
    readonly name: string | null
    readonly type: HealthcareOrganizationType | null
    readonly slug: string | null
  }
  readonly place: PublicPractice["place"]
  readonly price: Money | null
  readonly turnaroundHours: number | null
  readonly preparation: string | null
  readonly homeCollection: boolean
}

export type PublicTestKind = "blood" | "urine" | "stool" | "saliva" | "imaging"

export interface PublicOrganization {
  readonly id: string
  readonly name: string
  readonly organizationType: HealthcareOrganizationType
  readonly slug: string
  readonly summary: string | null
  readonly logoUrl: string | null
  readonly coverUrl: string | null
  /** True when the organization declares an emergency department. */
  readonly emergency: boolean
  /** Names of its active departments. */
  readonly departments: readonly string[]
  /** True when at least one of its places is open now in Dhaka. */
  readonly openNow: boolean
  /** Distance to the closest place, only when the visitor sent their point. */
  readonly distanceKm: number | null
  readonly facilities: readonly PublicFacility[]
}

export interface OpeningWindow {
  /** 0 is Sunday, as in JavaScript. */
  readonly weekday: number
  /** "09:00", Dhaka time. */
  readonly opens: string
  readonly closes: string
}

export interface PublicFacility {
  readonly name: string
  readonly city: string | null
  readonly district: string | null
  readonly address: string | null
  readonly phone: string | null
  readonly openingHours: readonly OpeningWindow[]
  readonly open24Hours: boolean
  readonly openNow: boolean
  readonly latitude: number | null
  readonly longitude: number | null
  readonly distanceKm: number | null
}

/** The fields every public catalogue entry has. */
export interface PublicCatalogEntry {
  readonly id: string
  readonly name: string
  readonly slug: string
}

export interface PublicSpecialty extends PublicCatalogEntry {
  readonly description: string | null
  /** Icon name from the UI icon set, chosen by admin. */
  readonly iconKey: string | null
  /** Plain-word problems this speciality treats; also matched by search. */
  readonly commonProblems: readonly string[]
  readonly parent: {
    readonly name: string | null
    readonly slug: string | null
  } | null
}

export interface PublicService extends PublicCatalogEntry {
  readonly description: string | null
  /** Lowest price among published offerings, or null. */
  readonly priceFrom: Money | null
  readonly deliveries: readonly PublicVisitMode[]
  readonly offerings: readonly PublicServiceOffering[]
}

export interface PublicServiceOffering {
  readonly provider: {
    readonly name: string | null
    readonly type: HealthcareOrganizationType | null
    readonly slug: string | null
  }
  readonly place: PublicPractice["place"]
  readonly description: string | null
  readonly durationMinutes: number | null
  readonly delivery: PublicVisitMode | null
  readonly price: Money | null
}

/** Lists and details return the same shape: the test with its offerings. */
export type PublicTest = PublicTestDetail

export type PublicPackage = Omit<
  HealthcarePackage,
  "workspaceId" | "publicationStatus" | "platformSuspended" | "version"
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

export type PublicArticleCategory = "news" | "health"

/** A published article. Staff fields (author, reviewer ids) are never sent. */
export interface PublicArticle {
  readonly slug: string
  readonly category: PublicArticleCategory
  readonly language: "en" | "bn"
  readonly title: string
  readonly summary: string | null
  readonly body: string
  readonly publishedAt: string | null
  /** True when a medical reviewer signed it off, on `reviewedOn`. */
  readonly medicallyReviewed: boolean
  readonly reviewedOn: string | null
  readonly specialty: { readonly name: string; readonly slug: string } | null
  readonly coverUrl: string | null
}

export type PublicContentPageType =
  "page" | "help" | "faq" | "legal" | "partner"

export interface PublicContentPage {
  readonly slug: string
  readonly pageType: PublicContentPageType
  readonly language: "en" | "bn"
  readonly title: string
  readonly body: string
  readonly position: number | null
  readonly updatedAt: string | null
}

export interface PublicJobOpening {
  readonly slug: string
  readonly title: string
  readonly location: string
  readonly body: string
  /** Last day to apply (Dhaka), or null when open until filled. */
  readonly closesOn: string | null
}
