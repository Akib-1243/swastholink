import type {
  ConsentAction,
  ConsentPurpose,
  ConsentStatus,
} from "@swastholink/contracts"

export const CONSENTS_PER_PAGE = 20

export const consentStatusLabels = {
  requested: "Waiting for your answer",
  denied: "Declined",
  active: "Active",
  revoked: "Withdrawn",
  expired: "Expired",
} as const satisfies Readonly<Record<ConsentStatus, string>>

export const consentStatusBadge = {
  requested: "warning",
  denied: "outline",
  active: "default",
  revoked: "outline",
  expired: "outline",
} as const satisfies Readonly<
  Record<ConsentStatus, "default" | "warning" | "outline">
>

export const consentPurposeLabels = {
  treatment: "Treatment",
  care_review: "Care review",
  second_opinion: "Second opinion",
} as const satisfies Readonly<Record<ConsentPurpose, string>>

export const consentActionLabels = {
  read: "Read",
  write: "Read and write",
} as const satisfies Readonly<Record<ConsentAction, string>>

export function formatConsentDate(value: string | null): string {
  if (!value) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}

export function formatConsentExpiry(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  const formatted = new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
  return `${formatted} (Dhaka)`
}

/** A consent that is active and has not run out yet. */
export function isConsentLive(
  status: ConsentStatus,
  validUntil: string
): boolean {
  if (status !== "active") {
    return false
  }
  const until = new Date(validUntil).getTime()
  return Number.isNaN(until) ? false : until > Date.now()
}
