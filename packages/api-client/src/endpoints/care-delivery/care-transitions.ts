import type {
  CareTransition,
  CreateCareTransitionRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-transitions"

export function createCareTransitionsEndpoints(transport: Transport) {
  const step = createCareStep<CareTransition>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareTransition,
      CreateCareTransitionRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    /** Only the workspace that was asked; also `decline` and `complete`. */
    accept: (id: string, version: number) => step(id, "accept", version),
    decline: (id: string, version: number) => step(id, "decline", version),
    complete: (id: string, version: number) => step(id, "complete", version),
    /** Only the workspace that asked. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
