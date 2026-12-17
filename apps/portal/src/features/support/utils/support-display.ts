export const SUPPORT_TICKETS_PER_PAGE = 20

/** The plain-language kind of help the patient asked for. */
export const supportCategoryLabels = {
  account: "Account",
  billing: "Billing",
  technical: "Technical problem",
  privacy: "Privacy",
  other: "Other",
} as const satisfies Readonly<Record<string, string>>

export function supportCategoryLabel(category: string): string {
  return (
    supportCategoryLabels[category as keyof typeof supportCategoryLabels] ??
    "General question"
  )
}

/** The plain-language state of a ticket. */
export function supportStatusLabel(status: string): string {
  switch (status) {
    case "open":
      return "Open"
    case "waiting":
      return "Waiting for your reply"
    case "escalated":
      return "Escalated"
    case "resolved":
      return "Resolved"
    case "closed":
      return "Closed"
    default:
      return "Open"
  }
}

/** When the ticket was raised, in the patient's own timezone. */
export function supportDate(value: string | null): string {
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
