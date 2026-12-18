import "server-only"
import type { ClinicalRecordKind, HealthGraph } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { GRAPH_PER_PAGE } from "../utils/graph-display"

export type HealthGraphResult =
  | { readonly status: "ok"; readonly result: HealthGraph }
  | { readonly status: "error" }

export async function getHealthGraph(params: {
  page: number
  recordKind?: ClinicalRecordKind
}): Promise<HealthGraphResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.graph.get(patientId, {
      page: params.page,
      perPage: GRAPH_PER_PAGE,
      recordKind: params.recordKind,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
