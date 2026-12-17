export const MESSAGE_THREADS_PER_PAGE = 20

/** When the message was sent, in the account's own timezone. */
export function messageTime(value: string | null): string {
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

/** The plain-language state of a thread. */
export function threadStatusLabel(status: string): string {
  switch (status) {
    case "open":
      return "Open"
    case "closed":
      return "Closed"
    case "archived":
      return "Archived"
    default:
      return "Open"
  }
}
