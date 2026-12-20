const dhaka = "Asia/Dhaka"

/** A date in Dhaka time, or null when there is none to show. */
export function formatDate(value: string | null | undefined): string | null {
  if (!value) return null
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return null
  return new Intl.DateTimeFormat("en-GB", {
    day: "numeric",
    month: "short",
    year: "numeric",
    timeZone: dhaka,
  }).format(date)
}

/** A date and time in Dhaka time, or null when there is none to show. */
export function formatDateTime(
  value: string | null | undefined
): string | null {
  if (!value) return null
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return null
  return new Intl.DateTimeFormat("en-GB", {
    day: "numeric",
    month: "short",
    year: "numeric",
    hour: "numeric",
    minute: "2-digit",
    timeZone: dhaka,
  }).format(date)
}

/** Minor units as money, for example 125050 BDT as "৳1,250.50". */
export function formatMoney(
  minor: number | null | undefined,
  currency = "BDT"
): string | null {
  if (minor === null || minor === undefined) return null
  return new Intl.NumberFormat("en-BD", {
    style: "currency",
    currency,
    currencyDisplay: "narrowSymbol",
  }).format(minor / 100)
}

/** A status code such as "checked_in" as "Checked in". */
export function humanize(value: string | null | undefined): string | null {
  if (!value) return null
  const text = value.replace(/[_-]+/g, " ").trim()
  return text.charAt(0).toUpperCase() + text.slice(1)
}

/** The page number from the URL: 1 when absent or not a valid page. */
export function pageFrom(value: string | string[] | undefined): number {
  if (typeof value !== "string" || !/^\d{1,6}$/.test(value)) return 1
  return Math.max(1, Number(value))
}

/** The calendar day in Dhaka, as YYYY-MM-DD, so two times can be compared by day. */
export function dhakaDay(value: string | Date): string {
  return new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Dhaka" }).format(
    new Date(value)
  )
}

/** The hour (0–23) in Dhaka. */
export function dhakaHour(value: string | Date): number {
  return Number(
    new Intl.DateTimeFormat("en-GB", {
      timeZone: "Asia/Dhaka",
      hour: "2-digit",
      hourCycle: "h23",
    }).format(new Date(value))
  )
}

/** The time of day in Dhaka, such as 08:30. */
export function formatTime(value: string | null | undefined): string | null {
  if (!value) return null
  return new Intl.DateTimeFormat("en-GB", {
    timeZone: "Asia/Dhaka",
    hour: "2-digit",
    minute: "2-digit",
  }).format(new Date(value))
}
