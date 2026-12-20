export const BOOKINGS_PER_PAGE = 20

export const bookingStatusLabels = {
  pending: "Awaiting confirmation",
  confirmed: "Confirmed",
  cancelled: "Cancelled",
} as const satisfies Readonly<
  Record<"pending" | "confirmed" | "cancelled", string>
>

export const bookingStatusBadge = {
  pending: "warning",
  confirmed: "default",
  cancelled: "outline",
} as const satisfies Readonly<
  Record<
    "pending" | "confirmed" | "cancelled",
    "default" | "warning" | "outline"
  >
>

export function formatBookingTime(value: string | null): string {
  if (value === null) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
