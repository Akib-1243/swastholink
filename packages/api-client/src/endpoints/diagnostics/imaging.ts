import type {
  CreateImagingStudyRequest,
  ImagingStudy,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type DiagnosticWorkFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/diagnostics/imaging"

export function createDiagnosticsImagingEndpoints(transport: Transport) {
  const step = createCareStep<ImagingStudy>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      ImagingStudy,
      CreateImagingStudyRequest,
      DiagnosticWorkFilters
    >(transport, BASE_PATH),
    /** Now, when `performedAt` is empty. */
    makeAvailable: (id: string, version: number, performedAt?: string) =>
      step(id, "make-available", version, { performedAt }),
    /** Refused until the order has a final report. */
    report: (id: string, version: number) => step(id, "report", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
