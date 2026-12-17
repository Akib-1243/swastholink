import {
  assertIdentifier,
  clampPageSize,
  type PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const HEALTH_MONITORING_PATH = "/api/v1/personal-health/health-monitoring"

export function createPersonalHealthMonitoringEndpoints(transport: Transport) {
  return {
    /** The signed-in patient's own monitoring plans. */
    listPlans<T = unknown>(
      params: PagePaginationParams & { readonly metricType?: string } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(HEALTH_MONITORING_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    /** One plan together with the readings recorded against it. */
    getPlan<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${HEALTH_MONITORING_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /** The readings the patient recorded, newest first. */
    listMeasurements<T = unknown>(
      params: PagePaginationParams & { readonly metricType?: string } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(`${HEALTH_MONITORING_PATH}/measurements`, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },
  }
}
