import type { CareTask, CreateCareTaskRequest } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-tasks"

export function createCareTasksEndpoints(transport: Transport) {
  const step = createCareStep<CareTask>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareTask,
      CreateCareTaskRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    complete: (id: string, version: number) => step(id, "complete", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
