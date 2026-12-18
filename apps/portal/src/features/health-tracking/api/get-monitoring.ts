import "server-only"
import type {
  HealthMeasurement,
  HealthMonitoringPlan,
  HealthMonitoringPlanDetail,
  OffsetPage,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { MONITORING_PLANS_PER_PAGE } from "../utils/monitoring-display"

export type MonitoringPlansResult =
  | { readonly status: "ok"; readonly result: OffsetPage<HealthMonitoringPlan> }
  | { readonly status: "error" }

export type MonitoringMeasurementsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<HealthMeasurement> }
  | { readonly status: "error" }

export type MonitoringPlanResult =
  | { readonly status: "ok"; readonly result: HealthMonitoringPlanDetail }
  | { readonly status: "error" }

/** The signed-in patient's own monitoring plans. */
export async function getMonitoringPlans(params: {
  page: number
  metricType?: string
}): Promise<MonitoringPlansResult> {
  try {
    const client = await createServerApiClient()
    const patientId = await getOwnPatientId()
    if (!patientId) return { status: "error" }

    const result = await client.personalHealth.monitoring.list({
      patientId,
      page: params.page,
      perPage: MONITORING_PLANS_PER_PAGE,
      metricType: params.metricType,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** The readings the signed-in patient recorded. */
export async function getMonitoringMeasurements(params: {
  page: number
  metricType?: string
}): Promise<MonitoringMeasurementsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.monitoring.listMeasurements({
      page: params.page,
      perPage: MONITORING_PLANS_PER_PAGE,
      metricType: params.metricType,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One plan of the signed-in patient, with the readings recorded against it. */
export async function getMonitoringPlan(
  id: string
): Promise<MonitoringPlanResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.monitoring.getById(id)
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
