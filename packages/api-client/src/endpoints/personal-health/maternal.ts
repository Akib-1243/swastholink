import type {
  CreateMaternalHealthEpisodeRequest,
  FinishMaternalHealthEpisodeRequest,
  MaternalHealthEpisode,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/personal-health/maternal-health"

export function createPersonalHealthMaternalEndpoints(transport: Transport) {
  const step = createCareStep<MaternalHealthEpisode>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      MaternalHealthEpisode,
      CreateMaternalHealthEpisodeRequest
    >(transport, BASE_PATH),
    /** The baby was born. */
    complete: (
      id: string,
      { version, ...rest }: FinishMaternalHealthEpisodeRequest
    ) => step(id, "complete", version, rest),
    /** The pregnancy ended in another way, or somebody else goes on with the care. */
    end: (
      id: string,
      { version, ...rest }: FinishMaternalHealthEpisodeRequest
    ) => step(id, "end", version, rest),
  }
}
