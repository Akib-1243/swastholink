import type {
  HomeCarePlan,
  CreateHomeCarePlanRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/home-care"

export function createCareHomeCareEndpoints(transport: Transport) {
  const step = createCareStep<HomeCarePlan>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      HomeCarePlan,
      CreateHomeCarePlanRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    activate: (id: string, version: number) => step(id, "activate", version),
    end: (id: string, version: number) => step(id, "end", version),
  }
}
