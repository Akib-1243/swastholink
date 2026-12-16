import type {
  CareCoordinationCase,
  CreateCareCoordinationCaseRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-coordination"

export function createCareCoordinationEndpoints(transport: Transport) {
  const step = createCareStep<CareCoordinationCase>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareCoordinationCase,
      CreateCareCoordinationCaseRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    close: (id: string, version: number) => step(id, "close", version),
  }
}
