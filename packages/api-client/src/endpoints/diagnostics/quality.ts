import type {
  CreateDiagnosticQualityReviewRequest,
  DiagnosticQualityReview,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints } from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/diagnostics/diagnostic-quality"

export function createDiagnosticsQualityEndpoints(transport: Transport) {
  return createCareRecordEndpoints<
    DiagnosticQualityReview,
    CreateDiagnosticQualityReviewRequest,
    { workspaceId?: string; patientId?: string; reportId?: string }
  >(transport, BASE_PATH)
}
