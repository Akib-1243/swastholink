import type { TrendPoint } from "@swastholink/ui/components/trend-chart"

const monthKey = new Intl.DateTimeFormat("en-CA", {
  year: "numeric",
  month: "2-digit",
  timeZone: "Asia/Dhaka",
})
const monthLabel = new Intl.DateTimeFormat("en-GB", {
  month: "short",
  timeZone: "Asia/Dhaka",
})

/**
 * Completed visits in each of the last `months` months, oldest first, counted
 * in Dhaka time. Cancelled and declined appointments are not visits.
 */
export function visitsByMonth(
  appointments: readonly {
    readonly status: string
    readonly startsAt: string | null
  }[],
  now = new Date(),
  months = 6
): TrendPoint[] {
  const buckets = new Map<string, number>()
  const points: { key: string; label: string }[] = []
  for (let back = months - 1; back >= 0; back -= 1) {
    const day = new Date(now.getFullYear(), now.getMonth() - back, 15)
    const key = monthKey.format(day)
    buckets.set(key, 0)
    points.push({ key, label: monthLabel.format(day) })
  }
  for (const appointment of appointments) {
    if (!appointment.startsAt) continue
    if (["cancelled", "declined", "no_show"].includes(appointment.status))
      continue
    const key = monthKey.format(new Date(appointment.startsAt))
    const count = buckets.get(key)
    if (count !== undefined) buckets.set(key, count + 1)
  }
  return points.map((point) => ({
    label: point.label,
    value: buckets.get(point.key) ?? 0,
  }))
}
