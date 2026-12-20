import {
  clinicalRecordKinds,
  type ClinicalRecordKind,
  type HealthRecord,
} from "@swastholink/contracts"
import { routes } from "@/config/routes"

export const TIMELINE_PER_PAGE = 20

export const timelineKindLabels = {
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

function firstQueryValue(
  raw: string | readonly string[] | undefined
): string | undefined {
  if (Array.isArray(raw)) {
    return raw[0]
  }
  return typeof raw === "string" ? raw : undefined
}

export function parseTimelineKind(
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

/** Only a plain ISO date is accepted; anything else is ignored rather than sent. */
export function parseDate(raw: string | readonly string[] | undefined) {
  const value = firstQueryValue(raw)
  if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    return undefined
  }
  const parsed = new Date(`${value}T00:00:00Z`)
  return Number.isNaN(parsed.getTime()) ? undefined : value
}

export function buildTimelineHref(params: {
  recordKind?: ClinicalRecordKind
  page?: number
  from?: string
  to?: string
}): string {
  const search = new URLSearchParams()
  if (params.recordKind) {
    search.set("recordKind", params.recordKind)
  }
  if (params.from) {
    search.set("from", params.from)
  }
  if (params.to) {
    search.set("to", params.to)
  }
  if (params.page && params.page > 1) {
    search.set("page", String(params.page))
  }
  const query = search.toString()
  return query ? `${routes.health.timeline}?${query}` : routes.health.timeline
}

/** The readable heading of one timeline entry, whatever kind it holds. */
export function timelineEntryTitle(entry: HealthRecord): string {
  const content = entry.content
  if (content === null) {
    return timelineKindLabels[entry.record.recordKind]
  }

  // A diagnosis and an observation both carry `display`; an allergy carries
  // `substance`; a clinical note carries a `body`.
  if ("display" in content && typeof content.display === "string") {
    return content.display
  }
  if ("substance" in content && typeof content.substance === "string") {
    return content.substance
  }
  if ("encounterType" in content) {
    return timelineKindLabels.encounter
  }

  return timelineKindLabels[entry.record.recordKind]
}

/** The one-line detail under the heading, or null when the kind has none. */
export function timelineEntryDetail(entry: HealthRecord): string | null {
  const content = entry.content
  if (content === null) {
    return null
  }

  if ("reaction" in content && content.reaction) {
    return `Reaction: ${content.reaction}`
  }
  if ("value" in content && content.value !== null && content.value !== "") {
    return content.unit
      ? `${content.value} ${content.unit}`
      : String(content.value)
  }
  if ("body" in content && typeof content.body === "string" && content.body) {
    return content.body
  }
  if ("encounterType" in content) {
    return content.encounterType.replaceAll("_", " ")
  }

  return null
}
