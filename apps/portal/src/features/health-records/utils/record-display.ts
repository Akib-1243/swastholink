import {
  clinicalRecordKinds,
  type AmendmentReason,
  type ClinicalRecordKind,
  type ClinicalRecordStatus,
  type PatientRecord,
} from "@swastholink/contracts"
import { routes } from "@/config/routes"

export const RECORDS_PER_PAGE = 20

export const recordKindLabels = {
  encounter: "Encounter",
  clinical_note: "Clinical note",
  diagnosis: "Diagnosis",
  allergy: "Allergy",
  observation: "Observation",
  diagnostic_report: "Diagnostic report",
  prescription: "Prescription",
  condition: "Condition",
  procedure: "Procedure",
  immunization: "Immunization",
  care_plan: "Care plan",
  referral: "Referral",
  medication_reconciliation: "Medicine review",
} as const satisfies Readonly<Record<ClinicalRecordKind, string>>

export const recordStatusDisplay = {
  final: { label: "Final", badgeVariant: "default" },
  amended: { label: "Corrected", badgeVariant: "warning" },
  entered_in_error: { label: "Entered in error", badgeVariant: "destructive" },
} as const satisfies Readonly<
  Record<
    ClinicalRecordStatus,
    { label: string; badgeVariant: "default" | "warning" | "destructive" }
  >
>

export const amendmentReasonLabels = {
  wrong_time: "Wrong date or time",
  wrong_patient: "Wrong patient",
  duplicate: "Duplicate record",
  incorrect_entry: "Incorrect entry",
  additional_information: "Additional information",
  status_change: "Status change",
} as const satisfies Readonly<Record<AmendmentReason, string>>

export function formatRecordTimestamp(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  const formatted = new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
  return `${formatted} (Dhaka)`
}

export function formatSourceSummary(record: PatientRecord): string {
  if (record.sourceKind === "external_system") {
    return record.source?.system
      ? `Imported from ${record.source.system}`
      : "Imported from external system"
  }

  const parts = [record.author?.name, record.workspace.name].filter(
    (part): part is string => Boolean(part && part.trim().length > 0)
  )
  return parts.length > 0 ? parts.join(" · ") : "Clinician record"
}

function formatContentKey(key: string): string {
  const spaced = key
    .replaceAll("_", " ")
    .replace(/([a-z0-9])([A-Z])/g, "$1 $2")
    .trim()
    .toLowerCase()
  return spaced.length > 0
    ? `${spaced.charAt(0).toUpperCase()}${spaced.slice(1)}`
    : key
}

function formatContentValue(value: unknown): string {
  if (value === null || value === undefined) {
    return "Not provided"
  }
  if (typeof value === "boolean") {
    return value ? "Yes" : "No"
  }
  if (typeof value === "string" || typeof value === "number") {
    return String(value)
  }
  try {
    return JSON.stringify(value)
  } catch {
    return "Not available"
  }
}

export function formatPreviousContent(
  content: Readonly<Record<string, unknown>> | null
): readonly { label: string; value: string }[] {
  if (content === null) {
    return []
  }

  return Object.entries(content).map(([key, value]) => ({
    label: formatContentKey(key),
    value: formatContentValue(value),
  }))
}

function firstQueryValue(
  raw: string | readonly string[] | undefined
): string | undefined {
  if (Array.isArray(raw)) {
    return raw[0]
  }
  return typeof raw === "string" ? raw : undefined
}

export function parseRecordKind(
  raw: string | readonly string[] | undefined
): ClinicalRecordKind | undefined {
  const value = firstQueryValue(raw)
  if (!value) {
    return undefined
  }
  return (clinicalRecordKinds as readonly string[]).includes(value)
    ? (value as ClinicalRecordKind)
    : undefined
}

export function parsePage(raw: string | readonly string[] | undefined): number {
  const value = firstQueryValue(raw)
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export function buildHealthRecordsHref(params: {
  recordKind?: ClinicalRecordKind
  page?: number
}): string {
  const search = new URLSearchParams()
  if (params.recordKind) {
    search.set("recordKind", params.recordKind)
  }
  if (params.page && params.page > 1) {
    search.set("page", String(params.page))
  }
  const query = search.toString()
  return query ? `${routes.health.records}?${query}` : routes.health.records
}
