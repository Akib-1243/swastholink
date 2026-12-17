import "server-only"
import type {
  ClinicalRecordKind,
  HealthRecord,
  OffsetPage,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { TIMELINE_PER_PAGE } from "../utils/timeline-display"

export type HealthTimelineResult =
  | { readonly status: "ok"; readonly result: OffsetPage<HealthRecord> }
  | { readonly status: "error" }

export async function getHealthTimeline(params: {
  recordKind?: ClinicalRecordKind
  page: number
  from?: string
  to?: string
}): Promise<HealthTimelineResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.timeline.list(patientId, {
      recordKind: params.recordKind,
      page: params.page,
      perPage: TIMELINE_PER_PAGE,
      from: params.from,
      to: params.to,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
