import type {
  CareEpisode,
  CreateCareEpisodeRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints, createCareStep } from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-episodes"

export function createCareEpisodesEndpoints(transport: Transport) {
  const step = createCareStep<CareEpisode>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<CareEpisode, CreateCareEpisodeRequest>(
      transport,
      BASE_PATH
    ),
    /** Also goes on after a hold. */
    activate: (id: string, version: number) => step(id, "activate", version),
    hold: (id: string, version: number) => step(id, "hold", version),
    complete: (id: string, version: number) => step(id, "complete", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
