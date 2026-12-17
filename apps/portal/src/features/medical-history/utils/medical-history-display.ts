import type { ClinicalRecordKind, PatientRecord } from "@swastholink/contracts"

export const MEDICAL_HISTORY_PER_PAGE = 20

export const medicalHistoryKindLabels = {
  encounter: "Encounter",
  clinical_note: "Clinical note",
  diagnosis: "Diagnosis",
  allergy: "Allergy",
  observation: "Observation",
  condition: "Condition",
  procedure: "Procedure",
  immunization: "Immunization",
  care_plan: "Care plan",
  diagnostic_report: "Diagnostic report",
  prescription: "Prescription",
  referral: "Referral",
  medication_reconciliation: "Medicine review",
} as const satisfies Readonly<Record<ClinicalRecordKind, string>>

/**
 * Groups the records by the year of the event, newest year first. The API
 * answers newest first, so the groups keep that order.
 */
export function groupByYear(
  records: readonly PatientRecord[]
): readonly { year: string; records: readonly PatientRecord[] }[] {
  const groups = new Map<string, PatientRecord[]>()

  for (const record of records) {
    const year = yearOf(record.eventAt)
    const existing = groups.get(year)
    if (existing) {
      existing.push(record)
    } else {
      groups.set(year, [record])
    }
  }

  return [...groups.entries()].map(([year, entries]) => ({
    year,
    records: entries,
  }))
}

export function yearOf(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Unknown date"
  }
  return String(date.getUTCFullYear())
}

export function formatHistoryDate(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
