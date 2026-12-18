import "server-only"
import type { OffsetPage, PreventiveHealthPlan } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { HEALTH_PLANS_PER_PAGE } from "../utils/health-plans-display"

export type PreventivePlansResult =
  | { readonly status: "ok"; readonly result: OffsetPage<PreventiveHealthPlan> }
  | { readonly status: "error" }

/** The signed-in patient's own preventive health plans. */
export async function getPreventivePlans(params: {
  page: number
}): Promise<PreventivePlansResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.preventive.list({
      patientId,
      page: params.page,
      perPage: HEALTH_PLANS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
