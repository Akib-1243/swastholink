/** Turns an API code such as `pending_review` into words. */
export function readable(code: string) {
  return code.replaceAll("_", " ")
}

export function formatDate(value: string | null) {
  return value ? new Date(value).toLocaleString() : "Unknown"
}

export type Tone = "positive" | "attention" | "negative" | "neutral"

const DATE_LIKE =
  /^\d{4}-\d{2}-\d{2}(?:[T ]\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:Z|[+-]\d{2}:?\d{2})?)?$/

/** `createdAt` → `Created at`, `patientId` → `Patient ID`. */
export function humanize(key: string) {
  return key
    .replace(/([a-z0-9])([A-Z])/g, "$1 $2")
    .replace(/[_.-]+/g, " ")
    .replace(/\bId\b/g, "ID")
    .replace(/\bIds\b/g, "IDs")
    .replace(/\bUrl\b/g, "URL")
    .replace(/^\w/, (c) => c.toUpperCase())
    .trim()
}

export function formatMoney(value: number) {
  return new Intl.NumberFormat("en-BD", {
    style: "currency",
    currency: "BDT",
    maximumFractionDigits: 0,
  }).format(value)
}

function formatDateValue(value: string) {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  const hasTime = value.includes("T") || value.includes(" ")
  return date.toLocaleString("en-GB", {
    dateStyle: "medium",
    ...(hasTime ? { timeStyle: "short" } : {}),
    timeZone: "Asia/Dhaka",
  })
}

/** Any scalar value as display text: dates, codes and booleans are made readable. */
export function formatValue(value: unknown): string {
  if (value === null || value === undefined || value === "") return "—"
  if (typeof value === "boolean") return value ? "Yes" : "No"
  if (typeof value === "number") {
    return Number.isInteger(value)
      ? value.toLocaleString("en-GB")
      : String(value)
  }
  if (typeof value === "string") {
    if (DATE_LIKE.test(value)) return formatDateValue(value)
    if (value.includes("_") && !value.includes(" ")) {
      const words = value.replaceAll("_", " ").toLowerCase()
      return words.charAt(0).toUpperCase() + words.slice(1)
    }
    return value
  }
  return "—"
}

const NAME_KEYS = [
  "name",
  "title",
  "subject",
  "reference",
  "code",
  "number",
  "displayName",
  "fullName",
  "email",
  "identifier",
]

/** The text that names a record: the preferred field, else the first name-like one. */
export function titleOf(
  row: Record<string, unknown> & { readonly id: string },
  preferred?: string
): string {
  if (preferred && typeof row[preferred] === "string" && row[preferred]) {
    return formatValue(row[preferred])
  }
  for (const key of NAME_KEYS) {
    const value = row[key]
    if (typeof value === "string" && value.trim()) return value
  }
  const fallback = Object.keys(row).find(
    (key) => key !== "id" && typeof row[key] === "string" && row[key]
  )
  return fallback ? formatValue(row[fallback]) : row.id
}

/** Scalar facts of a row, leaving out the id and the fields already shown elsewhere. */
export function factsOf(
  row: Record<string, unknown>,
  skip: readonly (string | undefined)[] = []
): readonly (readonly [string, string | number | boolean])[] {
  return Object.entries(row).filter(
    (entry): entry is [string, string | number | boolean] =>
      entry[0] !== "id" &&
      !skip.includes(entry[0]) &&
      ["string", "number", "boolean"].includes(typeof entry[1])
  )
}

const POSITIVE =
  /^(active|approved|completed|paid|verified|available|published|resolved|fulfilled|single|accepted|confirmed|enabled|settled|reconciled|passed|delivered|received|issued|success|succeeded|ready|ok)$/
const ATTENTION =
  /^(pending|draft|requested|submitted|scheduled|in_progress|processing|open|awaiting|queued|partial|new|planned|held|under_review|investigating|running|assigned|dispatched|in_transit|waiting|mitigating|submitted_for_review)$/
const NEGATIVE =
  /^(cancelled|canceled|rejected|failed|expired|revoked|suspended|void|blocked|declined|denied|disputed|overdue|missed|inactive|archived|closed|deceased|disabled|withdrawn|refused)$/

/** The colour family a status word belongs to. */
export function statusTone(status: string): Tone {
  const value = status.toLowerCase()
  if (POSITIVE.test(value)) return "positive"
  if (NEGATIVE.test(value)) return "negative"
  if (ATTENTION.test(value)) return "attention"
  return "neutral"
}

const BADGE_VARIANT = {
  positive: "success",
  attention: "warning",
  negative: "destructive",
  neutral: "default",
} as const

/** The Badge variant that matches a status tone. */
export function badgeVariant(tone: Tone) {
  return BADGE_VARIANT[tone]
}
