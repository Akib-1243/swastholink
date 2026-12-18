export const HEALTH_PLANS_PER_PAGE = 20

/** How a maternal health episode stands. */
export const maternalStatusLabels = {
  active: "Ongoing",
  completed: "Completed",
  ended: "Ended",
} as const satisfies Readonly<Record<string, string>>

export function maternalStatusLabel(status: string): string {
  return (
    maternalStatusLabels[status as keyof typeof maternalStatusLabels] ??
    "Recorded"
  )
}

/** Where a preventive plan stands. */
export const preventiveStatusLabels = {
  due: "Due",
  completed: "Completed",
  declined: "Declined",
  cancelled: "Cancelled",
} as const satisfies Readonly<Record<string, string>>

export function preventiveStatusLabel(status: string): string {
  return (
    preventiveStatusLabels[status as keyof typeof preventiveStatusLabels] ??
    "Recorded"
  )
}

/** A calendar date or timestamp in the patient's own timezone. */
export function healthPlanDate(value: string | null): string {
  if (!value) {
    return "Not set"
  }
  const dateOnly = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value)
  const date = dateOnly
    ? new Date(
        Date.UTC(
          Number.parseInt(dateOnly[1] ?? "", 10),
          Number.parseInt(dateOnly[2] ?? "", 10) - 1,
          Number.parseInt(dateOnly[3] ?? "", 10)
        )
      )
    : new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not set"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: dateOnly ? "UTC" : "Asia/Dhaka",
  }).format(date)
}
