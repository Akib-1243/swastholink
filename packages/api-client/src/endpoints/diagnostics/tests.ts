import type {
  DiagnosticTest,
  DiagnosticTestDetailsInput,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createDiagnosticsTestsEndpoints(transport: Transport) {
  return createCatalogEndpoints<DiagnosticTest, DiagnosticTestDetailsInput>(
    transport,
    "/api/v1/test-catalog"
  )
}
