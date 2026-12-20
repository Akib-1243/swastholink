/** "3.5-5.0", "3.5 – 5.0" or "3.5 to 5.0" as two numbers; anything else is null. */
export function parseReferenceRange(
  text: string | null | undefined
): { low: number; high: number } | null {
  if (!text) return null
  const match = text.match(
    /(-?\d+(?:\.\d+)?)\s*(?:-|–|—|to)\s*(-?\d+(?:\.\d+)?)/i
  )
  if (!match) return null
  const low = Number(match[1])
  const high = Number(match[2])
  return Number.isFinite(low) && Number.isFinite(high) && low < high
    ? { low, high }
    : null
}

export type ResultLevel = "normal" | "high" | "low" | "abnormal" | null

/** The lab's flag, or the range when the lab gave none, as plain words. */
export function resultLevel(
  interpretation: string | null | undefined,
  value: number | null,
  range: { low: number; high: number } | null
): ResultLevel {
  switch (interpretation) {
    case "N":
    case "NEG":
      return "normal"
    case "H":
    case "HH":
      return "high"
    case "L":
    case "LL":
      return "low"
    case "A":
    case "AA":
    case "POS":
      return "abnormal"
  }
  if (value === null || !range) return null
  if (value > range.high) return "high"
  if (value < range.low) return "low"
  return "normal"
}

export const resultLevelBadge = {
  normal: { label: "Normal", variant: "success" },
  high: { label: "High", variant: "destructive" },
  low: { label: "Low", variant: "warning" },
  abnormal: { label: "Needs attention", variant: "destructive" },
} as const
