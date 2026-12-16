import type {
  RehabilitationSession,
  CreateRehabilitationSessionRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/rehabilitation"

export function createCareRehabilitationEndpoints(transport: Transport) {
  const step = createCareStep<RehabilitationSession>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      RehabilitationSession,
      CreateRehabilitationSessionRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    complete: (id: string, version: number, noteRecordId?: string) =>
      step(id, "complete", version, { noteRecordId }),
    miss: (id: string, version: number) => step(id, "miss", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
