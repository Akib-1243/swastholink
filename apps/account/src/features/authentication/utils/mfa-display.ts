export function formatMfaDate(value: string): string {
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "UTC",
  }).format(new Date(value))
}

export function recoveryCodeCount(count: number): string {
  return `${count} backup ${count === 1 ? "code" : "codes"}`
}
