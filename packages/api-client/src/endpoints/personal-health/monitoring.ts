import type {
  CreateHealthMeasurementRequest,
  CreateHealthMonitoringPlanRequest,
  HealthMeasurement,
  HealthMonitoringPlan,
  HealthMonitoringPlanDetail,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
} from "../care-delivery/care-record"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/personal-health/health-monitoring"

export function createPersonalHealthMonitoringEndpoints(transport: Transport) {
  const step = createCareStep<HealthMonitoringPlan>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      HealthMonitoringPlan,
      CreateHealthMonitoringPlanRequest,
      {
        workspaceId?: string
        patientId?: string
        status?: string
        metricType?: string
      }
    >(transport, BASE_PATH),

    listMeasurements(
      params: PagePaginationParams & { metricType?: string } = {}
    ) {
      return transport.get<OffsetPage<HealthMeasurement>>(
        `${BASE_PATH}/measurements`,
        { query: { ...params } }
      )
    },

    /** With the newest readings. */
    getById(id: string): Promise<HealthMonitoringPlanDetail> {
      return transport.get<HealthMonitoringPlanDetail>(
        resourcePath(BASE_PATH, id)
      )
    },

    pause: (id: string, version: number) => step(id, "pause", version),
    resume: (id: string, version: number) => step(id, "resume", version),
    end: (id: string, version: number) => step(id, "end", version),

    /** The patient or a clinician adds a reading. Nobody is alerted. */
    addMeasurement(
      id: string,
      body: CreateHealthMeasurementRequest
    ): Promise<HealthMeasurement> {
      return transport.post<HealthMeasurement>(
        `${resourcePath(BASE_PATH, id)}/measurements`,
        { body }
      )
    },
  }
}
