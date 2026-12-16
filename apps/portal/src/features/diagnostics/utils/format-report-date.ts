/** Report timestamps are stored in UTC; show the same date in every time zone. */
export function formatReportDate(value: string | null): string {
  if (value === null) return "Not available"
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return "Not available"
  return new Intl.DateTimeFormat("en-GB", {
    day: "numeric",
    month: "short",
    year: "numeric",
    timeZone: "UTC",
  }).format(date)
}
