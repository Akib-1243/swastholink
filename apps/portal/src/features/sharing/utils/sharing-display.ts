import type { RecordShare } from "@swastholink/contracts"

export const SHARES_PER_PAGE = 20

export const shareStatusLabels = {
  active: "Active",
  expired: "Expired",
  revoked: "Withdrawn",
} as const satisfies Readonly<
  Record<RecordShare["status"], string>
>

export const shareStatusBadge = {
  active: "default",
  expired: "outline",
  revoked: "outline",
} as const satisfies Readonly<
  Record<RecordShare["status"], "default" | "outline">
>

export function formatShareDate(value: string | null): string {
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

/** A share that is active and has not run out yet. */
export function isShareLive(status: RecordShare["status"], expiresAt: string) {
  if (status !== "active") {
    return false
  }
  const until = new Date(expiresAt).getTime()
  return Number.isNaN(until) ? false : until > Date.now()
}
