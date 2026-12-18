import type {
  HealthcareOrganizationType,
  ProfessionCode,
} from "@swastholink/contracts"
import type { DirectoryQuery, DirectorySortOption } from "../types/directory-query"

/** The six professions Laravel publishes, in menu order. */
export const professionOptions = [
  { value: "physician", label: "Physicians", singular: "Physician" },
  { value: "nurse", label: "Nurses", singular: "Nurse" },
  { value: "pharmacist", label: "Pharmacists", singular: "Pharmacist" },
  { value: "dentist", label: "Dentists", singular: "Dentist" },
  { value: "lab_specialist", label: "Lab specialists", singular: "Lab specialist" },
  { value: "allied_health", label: "Allied health", singular: "Allied health professional" },
] as const satisfies readonly {
  value: ProfessionCode
  label: string
  singular: string
}[]

/** The five organization types Laravel publishes, in menu order. */
export const organizationTypeOptions = [
  { value: "hospital", label: "Hospitals", singular: "Hospital" },
  { value: "clinic", label: "Clinics", singular: "Clinic" },
  { value: "diagnostic_center", label: "Diagnostic centers", singular: "Diagnostic center" },
  { value: "pharmacy", label: "Pharmacies", singular: "Pharmacy" },
  { value: "telehealth", label: "Telehealth", singular: "Telehealth provider" },
] as const satisfies readonly {
  value: HealthcareOrganizationType
  label: string
  singular: string
}[]

export const sortOptions = [
  { value: "name", label: "Name, A to Z" },
  { value: "-name", label: "Name, Z to A" },
] as const satisfies readonly DirectorySortOption[]

/** Professionals can also be sorted by their next free time. */
export const professionalSortOptions = [
  ...sortOptions,
  { value: "soonest", label: "Soonest available" },
] as const satisfies readonly DirectorySortOption[]

export const availabilityOptions = [
  { value: "today", label: "Available today" },
  { value: "week", label: "Available this week" },
] as const

export type DirectorySort = DirectoryQuery["sort"]

export function isProfession(value: string): value is ProfessionCode {
  return professionOptions.some((option) => option.value === value)
}

export function isOrganizationType(
  value: string
): value is HealthcareOrganizationType {
  return organizationTypeOptions.some((option) => option.value === value)
}

/** "Physician" for "physician"; the raw code with spaces for anything unknown. */
export function professionLabel(value: string) {
  return (
    professionOptions.find((option) => option.value === value)?.singular ??
    value.replaceAll("_", " ")
  )
}

export function organizationTypeLabel(value: string) {
  return (
    organizationTypeOptions.find((option) => option.value === value)
      ?.singular ?? value.replaceAll("_", " ")
  )
}

/** Plural heading for a profession or organization type page. */
export function professionHeading(value: ProfessionCode) {
  return professionOptions.find((option) => option.value === value)!.label
}

export function organizationTypeHeading(value: HealthcareOrganizationType) {
  return organizationTypeOptions.find((option) => option.value === value)!
    .label
}

/** Builds a list address that keeps the current filters and drops empty ones. */
export function directoryHref(
  base: string,
  values: Readonly<Record<string, string | number | undefined>>
) {
  const params = new URLSearchParams()
  for (const [key, value] of Object.entries(values)) {
    if (value === undefined || value === "") continue
    if (key === "page" && value === 1) continue
    if (key === "sort" && value === "name") continue
    if (key === "view" && value === "grid") continue
    params.set(key, String(value))
  }
  const query = params.toString()
  return query ? `${base}?${query}` : base
}
