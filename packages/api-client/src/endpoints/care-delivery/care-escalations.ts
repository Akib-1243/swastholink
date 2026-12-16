import type {
  CareEscalation,
  CreateCareEscalationRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-escalations"

export function createCareEscalationsEndpoints(transport: Transport) {
  const step = createCareStep<CareEscalation>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareEscalation,
      CreateCareEscalationRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    acknowledge: (id: string, version: number) =>
      step(id, "acknowledge", version),
    resolve: (id: string, version: number) => step(id, "resolve", version),
  }
}
