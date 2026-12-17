import type {
  CaregiverAssignment,
  CreateCaregiverAssignmentRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type EpisodeFilters,
} from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/caregivers"

export function createCareCaregiversEndpoints(transport: Transport) {
  const step = createCareStep<CaregiverAssignment>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CaregiverAssignment,
      CreateCaregiverAssignmentRequest,
      EpisodeFilters
    >(transport, BASE_PATH),
    end: (id: string, version: number) => step(id, "end", version),
  }
}
