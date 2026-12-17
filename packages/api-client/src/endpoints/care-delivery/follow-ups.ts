import type { FollowUp, CreateFollowUpRequest } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/follow-ups"

export function createCareFollowUpsEndpoints(transport: Transport) {
  const step = createCareStep<FollowUp>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      FollowUp,
      CreateFollowUpRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    book: (id: string, version: number, appointmentId: string) =>
      step(id, "book", version, { appointmentId }),
    complete: (id: string, version: number) => step(id, "complete", version),
    miss: (id: string, version: number) => step(id, "miss", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
