/** Decimal text, never a number, so no amount is rounded. */
export interface Money {
  readonly amount: string
  readonly currency: string
}

/** An entry of a list that platform administrators maintain. */
export interface CatalogEntry {
  readonly id: string
  readonly code: string
  readonly name: string
  readonly slug: string
  readonly status: "active" | "inactive"
  readonly version: number
}

export interface HealthcareService extends CatalogEntry {
  readonly description: string | null
}

export interface DiagnosticTest extends CatalogEntry {
  readonly specimenType: string | null
}

export interface HealthcarePackage {
  readonly id: string
  readonly workspaceId: string
  readonly name: string
  readonly slug: string
  readonly price: Money | null
  readonly provider: {
    readonly kind: "organization" | "professional"
    readonly name: string | null
    readonly type: string | null
    readonly slug: string | null
  }
  readonly items: readonly {
    readonly kind: "service" | "test"
    readonly id: string
    readonly name: string
    readonly quantity: number
  }[]
  readonly publicationStatus: "draft" | "published"
  readonly version: number
}

/** Where a booking stands. */
export const bookingStatuses = [
  "pending",
  "requested",
  "confirmed",
  "completed",
  "cancelled",
  "no_show",
] as const

export type BookingStatus = (typeof bookingStatuses)[number]

/** A request by a patient for a service from a provider. */
export interface Booking {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string
  readonly serviceOfferingId: string | null
  readonly appointmentId: string | null
  readonly status: BookingStatus
  readonly patientNote: string | null
  readonly createdAt: string | null
}

/** Where an order stands. */
export const orderStatuses = [
  "draft",
  "placed",
  "accepted",
  "completed",
  "fulfilled",
  "cancelled",
] as const

export type OrderStatus = (typeof orderStatuses)[number]

/** One line on an order. */
export interface AccessOrderItem {
  readonly id: string
  readonly serviceId: string | null
  readonly description: string
  readonly quantity: number
  readonly unitPriceMinor: number
  readonly totalMinor: number
}

/** What a patient ordered from a provider. */
export interface AccessOrder {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string
  readonly orderedAt: string | null
  readonly currency: string
  readonly totalMinor: number
  readonly status: OrderStatus
  readonly items: readonly AccessOrderItem[]
  readonly createdAt: string | null
}

/** Where a reservation stands. */
export const reservationStatuses = [
  "held",
  "used",
  "released",
  "expired",
] as const

export type ReservationStatus = (typeof reservationStatuses)[number]

/** A place held for a short time while the patient pays. */
export interface Reservation {
  readonly id: string
  readonly version: number
  readonly availabilityId: string
  readonly bookingId: string | null
  readonly quantity: number
  readonly expiresAt: string | null
  readonly status: ReservationStatus
  readonly createdAt: string | null
}

/** Where a review stands before it is published. */
export const moderationStatuses = ["pending", "published", "rejected"] as const

export type ModerationStatus = (typeof moderationStatuses)[number]

/** A patient's account of a visit or a booking. */
export interface Review {
  readonly id: string
  readonly version: number
  readonly appointmentId: string | null
  readonly bookingId: string | null
  readonly rating: number
  readonly body: string | null
  readonly moderationStatus: ModerationStatus
  readonly providerReply: string | null
  readonly createdAt: string | null
}
