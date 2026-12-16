import type { CareVisit, CreateCareVisitRequest } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-visits"

export function createCareVisitsEndpoints(transport: Transport) {
  const step = createCareStep<CareVisit>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareVisit,
      CreateCareVisitRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    start: (id: string, version: number) => step(id, "start", version),
    complete: (id: string, version: number, encounterId?: string) =>
      step(id, "complete", version, { encounterId }),
    miss: (id: string, version: number) => step(id, "miss", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
