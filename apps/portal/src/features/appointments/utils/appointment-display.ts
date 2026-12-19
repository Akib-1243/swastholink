import type { AppointmentStatus } from "../types/patient-appointment"

export const APPOINTMENTS_PER_PAGE = 20

export const appointmentStatusLabels = {
  pending: "Awaiting confirmation",
  requested: "Awaiting confirmation",
  confirmed: "Confirmed",
  checked_in: "Checked in",
  completed: "Completed",
  cancelled: "Cancelled",
  no_show: "Missed",
  declined: "Declined",
} as const satisfies Readonly<Record<AppointmentStatus, string>>

export const appointmentStatusBadge = {
  pending: "warning",
  requested: "warning",
  confirmed: "default",
  checked_in: "default",
  completed: "outline",
  cancelled: "outline",
  no_show: "outline",
  declined: "outline",
} as const satisfies Readonly<
  Record<AppointmentStatus, "default" | "warning" | "outline">
>

export const visitTypeLabels = {
  first: "First visit",
  follow_up: "Follow-up",
  report_review: "Report review",
} as const

export const visitModeLabels = {
  in_person: "In person",
  video: "Video call",
  home: "Home visit",
} as const

/** States in which the patient can still change, move or cancel the appointment. */
const OPEN: readonly string[] = ["pending", "requested", "confirmed"]

export function formatAppointmentTime(value: string | null): string {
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

/** The calendar day in Bangladesh, as YYYY-MM-DD. */
export function dhakaDay(value: string | null): string | undefined {
  if (value === null) {
    return undefined
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return undefined
  }
  return new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Dhaka" }).format(
    date
  )
}

/** True while the appointment is open and has not started: the patient may still change it. */
export function isUpcoming(value: string | null, status: string): boolean {
  if (!OPEN.includes(status) || value === null) {
    return false
  }
  const starts = new Date(value).getTime()
  return Number.isNaN(starts) ? false : starts > Date.now()
}

/** What a cancel reason code means to the patient. */
export function cancelReasonText(code: string | null): string | null {
  if (code === "rescheduled") {
    return "Moved to another time."
  }
  return code === null ? null : "Cancelled."
}
