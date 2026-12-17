import type {
  CreateLaboratoryWorkItemRequest,
  LaboratoryWorkItem,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type DiagnosticWorkFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/diagnostics/laboratory"

export function createDiagnosticsLaboratoryEndpoints(transport: Transport) {
  const step = createCareStep<LaboratoryWorkItem>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      LaboratoryWorkItem,
      CreateLaboratoryWorkItemRequest,
      DiagnosticWorkFilters & { specimenId?: string }
    >(transport, BASE_PATH),
    /** Refused until the sample is received. */
    start: (id: string, version: number) => step(id, "start", version),
    submitReview: (id: string, version: number) =>
      step(id, "submit-review", version),
    complete: (id: string, version: number) => step(id, "complete", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
