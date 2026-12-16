import type {
  MedicationSupportTask,
  CreateMedicationSupportTaskRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/medication-support"

export function createCareMedicationSupportEndpoints(transport: Transport) {
  const step = createCareStep<MedicationSupportTask>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      MedicationSupportTask,
      CreateMedicationSupportTaskRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    take: (id: string, version: number) => step(id, "take", version),
    /** Only after `dueAt`; use `skip` before it. */
    miss: (id: string, version: number) => step(id, "miss", version),
    skip: (id: string, version: number) => step(id, "skip", version),
  }
}
