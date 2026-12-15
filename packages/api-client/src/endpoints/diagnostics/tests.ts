import type { DiagnosticTest } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createDiagnosticsTestsEndpoints(transport: Transport) {
  return createCatalogEndpoints<
    DiagnosticTest,
    Pick<DiagnosticTest, "specimenType">
  >(transport, "/api/v1/test-catalog")
}
