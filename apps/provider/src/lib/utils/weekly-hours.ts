export const weekdays = [
  "Monday",
  "Tuesday",
  "Wednesday",
  "Thursday",
  "Friday",
  "Saturday",
  "Sunday",
] as const

export interface DayHours {
  readonly open: boolean
  readonly start: string
  readonly end: string
}

export type WeeklyHours = Readonly<Record<(typeof weekdays)[number], DayHours>>

/** Every day closed, so that no hours look chosen before someone sets them. */
export const closedWeek = Object.fromEntries(
  weekdays.map((day) => [day, { open: false, start: "09:00", end: "17:00" }])
) as WeeklyHours

export function countOpenDays(hours: WeeklyHours) {
  return weekdays.filter((day) => hours[day].open).length
}
