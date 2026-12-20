import type {
  Money,
  PublicPractice,
  PublicVisitMode,
} from "@swastholink/contracts"

/** "৳800" for whole taka, "BDT 12.50" otherwise; null when there is no price. */
export function formatMoney(price: Money | null | undefined): string | null {
  if (!price) return null
  const amount = Number(price.amount)
  if (!Number.isFinite(amount)) return `${price.currency} ${price.amount}`
  if (price.currency === "BDT" && Number.isInteger(amount)) {
    return `৳${new Intl.NumberFormat("en-IN").format(amount)}`
  }
  try {
    return new Intl.NumberFormat("en", {
      style: "currency",
      currency: price.currency,
      currencyDisplay: "code",
    }).format(amount)
  } catch {
    return `${price.currency} ${price.amount}`
  }
}

const visitModes: Record<PublicVisitMode, string> = {
  in_person: "In person",
  video: "Video visit",
  home: "At home",
}

export function visitModeLabel(mode: PublicVisitMode | null | undefined) {
  return mode ? visitModes[mode] : null
}

/** "Within 6 hours", "Next day", "In 3 days". */
export function turnaroundLabel(hours: number | null | undefined) {
  if (hours === null || hours === undefined) return null
  if (hours <= 24) return `Within ${hours} hour${hours === 1 ? "" : "s"}`
  const days = Math.ceil(hours / 24)
  return days === 1 ? "Next day" : `In ${days} days`
}

/** "Gulshan, Dhaka" from a place; null when it has neither. */
export function placeLabel(place: PublicPractice["place"]) {
  if (!place) return null
  return (
    [place.city, place.district]
      .filter((part, index, all) => part && all.indexOf(part) === index)
      .join(", ") || null
  )
}

const languageNames: Record<string, string> = {
  bn: "Bangla",
  en: "English",
  hi: "Hindi",
  ur: "Urdu",
  ar: "Arabic",
}

export function languageLabel(code: string) {
  return languageNames[code] ?? code.toUpperCase()
}

/** "12 years" since the given year, or null. */
export function experienceLabel(sinceYear: number | null) {
  if (!sinceYear) return null
  const years = new Date().getFullYear() - sinceYear
  return years < 1
    ? "Less than a year"
    : `${years} year${years === 1 ? "" : "s"} of practice`
}

/** "Open 24 hours" or "Sat–Thu 09:00–21:00" style lines, one per distinct time window. */
const weekdayNames = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"]

export function openingLines(
  windows: readonly { weekday: number; opens: string; closes: string }[]
) {
  const byTime = new Map<string, number[]>()
  for (const window of windows) {
    const key = `${window.opens}–${window.closes}`
    byTime.set(key, [...(byTime.get(key) ?? []), window.weekday])
  }
  return [...byTime.entries()].map(([time, days]) => ({
    days: [...new Set(days)]
      .sort((a, b) => a - b)
      .map((day) => weekdayNames[day] ?? "")
      .join(", "),
    time,
  }))
}
