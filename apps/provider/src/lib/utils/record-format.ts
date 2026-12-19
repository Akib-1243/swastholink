/** Small formatting helpers shared by the provider record boards. */

export type Scalar = string | number | boolean

export type Tone = "positive" | "attention" | "negative" | "neutral"

const DATE_LIKE = /^\d{4}-\d{2}-\d{2}(?:[T ]\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:Z|[+-]\d{2}:?\d{2})?)?$/

export function isDateLike(value: string) {
  return DATE_LIKE.test(value)
}

/** `createdAt` → `Created at`, `patientId` → `Patient ID`. */
export function humanize(key: string) {
  return key
    .replace(/([a-z0-9])([A-Z])/g, "$1 $2")
    .replace(/[_.-]+/g, " ")
    .replace(/\bId\b/g, "ID")
    .replace(/\bIds\b/g, "IDs")
    .replace(/\bUrl\b/g, "URL")
    .replace(/\bApi\b/g, "API")
    .replace(/^\w/, (c) => c.toUpperCase())
    .trim()
}

export function formatDate(value: string) {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  const hasTime = value.includes("T") || value.includes(" ")
  return date.toLocaleString("en-GB", {
    dateStyle: "medium",
    ...(hasTime ? { timeStyle: "short" } : {}),
    timeZone: "Asia/Dhaka",
  })
}

export function formatMoney(value: number) {
  return new Intl.NumberFormat("en-BD", {
    style: "currency",
    currency: "BDT",
    maximumFractionDigits: 0,
  }).format(value)
}

export function formatValue(value: unknown): string {
  if (value === null || value === undefined || value === "") return "—"
  if (typeof value === "boolean") return value ? "Yes" : "No"
  if (typeof value === "number") {
    return Number.isInteger(value) ? value.toLocaleString("en-GB") : String(value)
  }
  if (typeof value === "string") {
    if (isDateLike(value)) return formatDate(value)
    if (value.includes("_") && !value.includes(" ")) {
      const words = value.replaceAll("_", " ").toLowerCase()
      return words.charAt(0).toUpperCase() + words.slice(1)
    }
    return value
  }
  return "—"
}

export function isScalar(value: unknown): value is Scalar {
  return ["string", "number", "boolean"].includes(typeof value)
}

const NAME_KEYS = [
  "name",
  "title",
  "subject",
  "label",
  "displayName",
  "fullName",
  "reference",
  "code",
  "number",
  "batchNumber",
  "registrationNumber",
  "identifier",
  "email",
]

/** The text that names a record: the preferred field, else the first name-like one. */
export function titleKeyOf(row: Record<string, unknown>, preferred?: string): string | undefined {
  if (preferred && isScalar(row[preferred])) return preferred
  for (const key of NAME_KEYS) {
    const value = row[key]
    if (typeof value === "string" && value.trim()) return key
  }
  return Object.keys(row).find((key) => key !== "id" && isScalar(row[key]))
}

export function titleOf(row: Record<string, unknown> & { readonly id: string }, preferred?: string) {
  const key = titleKeyOf(row, preferred)
  return key ? formatValue(row[key]) : row.id
}

/** Scalar facts of a row, leaving out the id and the fields already shown elsewhere. */
export function factsOf(
  row: Record<string, unknown>,
  skip: readonly (string | undefined)[] = []
): readonly (readonly [string, Scalar])[] {
  return Object.entries(row).filter((entry): entry is [string, Scalar] => {
    const [key, value] = entry
    if (key === "id") return false
    if (skip.includes(key)) return false
    return isScalar(value)
  })
}

const POSITIVE =
  /^(active|approved|completed|paid|verified|available|published|resolved|fulfilled|dispensed|accepted|released|confirmed|enabled|settled|reconciled|passed|delivered|received|issued|granted|connected|current|ok|success|succeeded|healthy|online|ready)$/
const ATTENTION =
  /^(pending|draft|requested|submitted|scheduled|in_progress|in-progress|processing|open|awaiting|queued|partial|triage|new|planned|on_hold|on-hold|held|review|under_review|investigating|in_transit|in-transit|reserved|booked|running|assigned|dispatched|en_route|on_scene|transporting|collected|sent)$/
const NEGATIVE =
  /^(cancelled|canceled|rejected|failed|expired|revoked|suspended|void|recalled|quarantined|blocked|declined|denied|disputed|overdue|missed|inactive|archived|closed|discharged|deceased|offline|error|no_show|unavailable|terminated|dismissed|hidden)$/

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

export function toneClass(tone: Tone) {
  switch (tone) {
    case "positive":
      return "bg-success/10 text-success"
    case "attention":
      return "bg-amber-500/10 text-amber-700 dark:text-amber-400"
    case "negative":
      return "bg-destructive/10 text-destructive"
    default:
      return "bg-muted text-muted-foreground"
  }
}
