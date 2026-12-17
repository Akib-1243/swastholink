export const APPOINTMENTS_PER_PAGE = 20

export const appointmentStatusLabels = {
  pending: "Awaiting confirmation",
  confirmed: "Confirmed",
  cancelled: "Cancelled",
} as const satisfies Readonly<
  Record<"pending" | "confirmed" | "cancelled", string>
>

export const appointmentStatusBadge = {
  pending: "warning",
  confirmed: "default",
  cancelled: "outline",
} as const satisfies Readonly<
  Record<"pending" | "confirmed" | "cancelled", "default" | "warning" | "outline">
>

export function formatAppointmentTime(value: string): string {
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

/** True when the appointment has not started yet and is not cancelled. */
export function isUpcoming(value: string, status: string): boolean {
  if (status === "cancelled") {
    return false
  }
  const starts = new Date(value).getTime()
  return Number.isNaN(starts) ? false : starts > Date.now()
}
