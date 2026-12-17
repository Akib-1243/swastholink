export const NOTIFICATIONS_PER_PAGE = 20

/** The kinds of message the account may receive. */
export const notificationCategoryLabels = {
  appointment: "Appointment",
  result: "Test result",
  prescription: "Prescription",
  consent: "Consent",
  billing: "Billing",
  system: "System",
} as const satisfies Readonly<Record<string, string>>

export function notificationCategoryLabel(category: string): string {
  return (
    notificationCategoryLabels[
      category as keyof typeof notificationCategoryLabels
    ] ?? "Update"
  )
}

/** When the message arrived, in the account's own timezone. */
export function notificationTime(value: string | null): string {
  if (!value) {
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
