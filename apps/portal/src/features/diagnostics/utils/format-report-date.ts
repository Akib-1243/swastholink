/** The date in Bangladesh, as on the health records pages, wherever the server runs. */
export function formatReportDate(value: string | null): string {
  if (value === null) return "Not available"
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return "Not available"
  return new Intl.DateTimeFormat("en-GB", {
    day: "numeric",
    month: "short",
    year: "numeric",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
