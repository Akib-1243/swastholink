const moment = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeStyle: "short",
})
const day = new Intl.DateTimeFormat("en-GB", {
  dateStyle: "medium",
  timeZone: "UTC",
})

export function formatDateTime(value: string | null) {
  return value ? moment.format(new Date(value)) : "Not recorded"
}

/** For a date without a time, such as a birth date. */
export function formatDate(value: string | null) {
  return value ? day.format(new Date(value)) : "Not recorded"
}

/** A day picked in a calendar that works in `timeZone`. */
export function formatCalendarDay(value: Date, timeZone: string) {
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "full",
    timeZone,
  }).format(value)
}

/** "entered_in_error" becomes "Entered in error". */
export function humanize(code: string) {
  const text = code.replace(/[_-]/g, " ")
  return text.charAt(0).toUpperCase() + text.slice(1)
}

/** The value of a `datetime-local` input for a moment, in the browser's time zone. */
export function toLocalInput(value: string | Date) {
  const date = new Date(value)
  return new Date(date.getTime() - date.getTimezoneOffset() * 60_000)
    .toISOString()
    .slice(0, 16)
}

export function fromLocalInput(value: string) {
  return new Date(value).toISOString()
}
