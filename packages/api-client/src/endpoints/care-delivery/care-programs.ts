import type {
  CareProgram,
  CreateCareProgramRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints, createCareStep } from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-programs"

export function createCareProgramsEndpoints(transport: Transport) {
  const step = createCareStep<CareProgram>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      CareProgram,
      CreateCareProgramRequest,
      { search?: string; workspaceId?: string; status?: string }
    >(transport, BASE_PATH),
    /** Only a manager of the workspace; also `create` and `close`. */
    activate: (id: string, version: number) => step(id, "activate", version),
    close: (id: string, version: number) => step(id, "close", version),
  }
}
