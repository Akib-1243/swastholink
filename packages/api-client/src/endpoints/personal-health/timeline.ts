import type { HealthRecord, OffsetPage } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  patientViewPath,
  timelineQuery,
  type HealthTimelineParams,
} from "./views"

export function createPersonalHealthTimelineEndpoints(transport: Transport) {
  return {
    /** Newest event first. */
    list(
      patientId: string,
      params: HealthTimelineParams = {}
    ): Promise<OffsetPage<HealthRecord>> {
      return transport.get<OffsetPage<HealthRecord>>(
        patientViewPath(patientId, "health-timeline"),
        { query: timelineQuery(params) }
      )
    },
  }
}
