import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ClinicalRecordKind,
  PagePaginationParams,
} from "@swastholink/contracts"

/** Filters of the timeline and the graph. */
export type HealthTimelineParams = PagePaginationParams & {
  recordKind?: ClinicalRecordKind
  from?: string
  to?: string
}

export function patientViewPath(patientId: string, view: string): string {
  return `/api/v1/patients/${encodeURIComponent(assertIdentifier(patientId))}/${view}`
}

export function timelineQuery(params: HealthTimelineParams) {
  return { ...params, perPage: clampPageSize(params.perPage) }
}
