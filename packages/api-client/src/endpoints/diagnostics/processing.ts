import type {
  CreateDiagnosticProcessingEventRequest,
  DiagnosticProcessingEvent,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  type DiagnosticWorkFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/diagnostics/diagnostic-processing"

export function createDiagnosticsProcessingEndpoints(transport: Transport) {
  return createCareRecordEndpoints<
    DiagnosticProcessingEvent,
    CreateDiagnosticProcessingEventRequest,
    DiagnosticWorkFilters
  >(transport, BASE_PATH)
}
