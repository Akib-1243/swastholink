const DHAKA = "Asia/Dhaka"

export interface SlotDay {
  /** Calendar day in Bangladesh time, `YYYY-MM-DD`. */
  readonly date: string
  /** `Today` for the first day, else the short weekday. */
  readonly weekday: string
  /** Day of the month. */
  readonly dayNumber: string
}

function dayKey(date: Date) {
  return new Intl.DateTimeFormat("en-CA", {
    timeZone: DHAKA,
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
  }).format(date)
}

/** The next days in Bangladesh time, today first. */
export function upcomingDays(count = 7, now = new Date()): readonly SlotDay[] {
  const weekday = new Intl.DateTimeFormat("en-GB", {
    timeZone: DHAKA,
    weekday: "short",
  })
  const dayNumber = new Intl.DateTimeFormat("en-GB", {
    timeZone: DHAKA,
    day: "numeric",
  })
  return Array.from({ length: count }, (_, offset) => {
    const date = new Date(now.getTime() + offset * 86_400_000)
    return {
      date: dayKey(date),
      weekday: offset === 0 ? "Today" : weekday.format(date),
      dayNumber: dayNumber.format(date),
    }
  })
}

/** `09:30` in Bangladesh time. */
export function formatSlotTime(iso: string) {
  const date = new Date(iso)
  if (Number.isNaN(date.getTime())) return iso
  return new Intl.DateTimeFormat("en-GB", {
    timeZone: DHAKA,
    hour: "2-digit",
    minute: "2-digit",
    hour12: false,
  }).format(date)
}

const VISIT_MODES: Readonly<Record<string, string>> = {
  in_person: "In person",
  video: "Video",
  home: "Home visit",
}

export function visitModeLabel(mode: string | undefined) {
  if (!mode) return null
  return VISIT_MODES[mode] ?? mode.replaceAll("_", " ")
}

/** The plan's fee in major units, or null when the schedule hides it. */
export function formatSlotFee(
  feeMinor: number | undefined,
  currency: string | undefined
) {
  if (feeMinor === undefined || Number.isNaN(feeMinor)) return null
  const code = currency ?? "BDT"
  try {
    return new Intl.NumberFormat("en-BD", {
      style: "currency",
      currency: code,
      maximumFractionDigits: 0,
    }).format(feeMinor / 100)
  } catch {
    return `${(feeMinor / 100).toLocaleString("en-GB")} ${code}`.trim()
  }
}
