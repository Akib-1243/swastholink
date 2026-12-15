import type {
  DiagnosticResultContent,
  DiagnosticResultDetails,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "../clinical/entries"

export function createDiagnosticsResultsEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<
    DiagnosticResultContent,
    DiagnosticResultContent,
    DiagnosticResultContent,
    Record<never, string>,
    DiagnosticResultDetails
  >(transport, "/api/v1/diagnostic-results")
}
