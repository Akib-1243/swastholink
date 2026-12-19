import type {
  DiagnosticReport,
  DiagnosticReportDetails,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/diagnostics/diagnostic-reports"

/** Reading only. Reports are written through the diagnostic results. */
export function createDiagnosticsReportsEndpoints(transport: Transport) {
  return {
    list: createResourceReader<
      DiagnosticReport,
      { workspaceId?: string; patientId?: string }
    >(transport, BASE_PATH).list,

    /** With the measured values the reader may open. */
    getById(id: string): Promise<DiagnosticReportDetails> {
      return transport.get<DiagnosticReportDetails>(resourcePath(BASE_PATH, id))
    },
    /** Writes a report, the same way as diagnostic results; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
