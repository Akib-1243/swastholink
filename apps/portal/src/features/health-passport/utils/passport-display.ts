import type {
  HealthPassport,
  HealthSectionName,
  HealthSections,
} from "@swastholink/contracts"

export const PASSPORT_SECTION_LABELS = {
  allergies: "Allergies",
  diagnoses: "Diagnoses",
  observations: "Observations",
  encounters: "Encounters",
  reports: "Diagnostic reports",
} as const satisfies Readonly<Record<HealthSectionName, string>>

export const PASSPORT_SECTION_ORDER = [
  "allergies",
  "diagnoses",
  "observations",
  "encounters",
  "reports",
] as const satisfies readonly HealthSectionName[]

/**
 * The sections the backend returned, in a fixed order. A section the backend
 * did not return is not shown at all: it is not the same as an empty section.
 */
export function passportSections(
  passport: HealthPassport
): readonly {
  name: HealthSectionName
  section: HealthSections[HealthSectionName]
}[] {
  const sections = passport.sections
  return PASSPORT_SECTION_ORDER.flatMap((name) => {
    const section = sections[name]
    return section ? [{ name, section }] : []
  })
}

export function formatPassportDate(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
