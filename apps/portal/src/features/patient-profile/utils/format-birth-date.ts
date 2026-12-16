/** A birth date has no time zone; UTC keeps it on the same day everywhere. */
export function formatBirthDate(birthDate: string): string {
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "long",
    timeZone: "UTC",
  }).format(new Date(`${birthDate}T00:00:00Z`))
}
