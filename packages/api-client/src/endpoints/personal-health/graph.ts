import type { HealthGraph } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  patientViewPath,
  timelineQuery,
  type HealthTimelineParams,
} from "./views"

export function createPersonalHealthGraphEndpoints(transport: Transport) {
  return {
    /** Draws one page of the timeline. */
    get(
      patientId: string,
      params: HealthTimelineParams = {}
    ): Promise<HealthGraph> {
      return transport.get<HealthGraph>(
        patientViewPath(patientId, "health-graph"),
        { query: timelineQuery(params) }
      )
    },
  }
}
