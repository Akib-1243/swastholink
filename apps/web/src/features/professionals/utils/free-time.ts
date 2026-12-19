const ZONE = "Asia/Dhaka"

const dayKey = new Intl.DateTimeFormat("en-CA", {
  timeZone: ZONE,
  year: "numeric",
  month: "2-digit",
  day: "2-digit",
})
const time = new Intl.DateTimeFormat("en-GB", {
  timeZone: ZONE,
  hour: "numeric",
  minute: "2-digit",
  hour12: true,
})
const day = new Intl.DateTimeFormat("en-GB", {
  timeZone: ZONE,
  weekday: "short",
  day: "numeric",
  month: "short",
})

/** "Today, 2:30 pm", "Tomorrow, 9:00 am" or "Mon 22 Dec, 9:00 am", in Dhaka time. */
export function formatFreeTime(iso: string, now: Date = new Date()): string {
  const at = new Date(iso)
  const today = dayKey.format(now)
  const tomorrow = dayKey.format(new Date(now.getTime() + 24 * 60 * 60 * 1000))
  const key = dayKey.format(at)
  const label =
    key === today ? "Today" : key === tomorrow ? "Tomorrow" : day.format(at)
  return `${label}, ${time.format(at)}`
}

/** The Dhaka calendar day of a time, as YYYY-MM-DD. */
export function bangladeshDay(iso: string): string {
  return dayKey.format(new Date(iso))
}

/** Free times grouped by Dhaka day, in order, for the profile page. */
export function groupFreeTimes(times: readonly string[]) {
  const groups = new Map<
    string,
    { label: string; times: { iso: string; time: string }[] }
  >()
  for (const iso of times) {
    const at = new Date(iso)
    const key = dayKey.format(at)
    const group = groups.get(key) ?? { label: day.format(at), times: [] }
    group.times.push({ iso, time: time.format(at) })
    groups.set(key, group)
  }
  return [...groups.values()]
}

/** Two letters for an avatar, skipping titles such as "Dr.". */
export function initialsOf(name: string): string {
  const words = name
    .split(/\s+/)
    .filter((word) => word && !/^(dr|prof|mr|mrs|ms)\.?$/i.test(word))
  return words
    .slice(0, 2)
    .map((word) => word[0]?.toUpperCase() ?? "")
    .join("")
}
