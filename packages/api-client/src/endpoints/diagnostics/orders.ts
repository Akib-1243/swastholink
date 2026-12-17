import type {
  CreateDiagnosticOrderRequest,
  DiagnosticOrder,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/diagnostic-orders"

/** Orders you placed, and orders your workspace performs. Every call names the workspace. */
export function createDiagnosticsOrdersEndpoints(transport: Transport) {
  return {
    list: createResourceReader<
      DiagnosticOrder,
      {
        workspaceId: string
        patientId?: string
        status?: DiagnosticOrder["status"]
      }
    >(transport, BASE_PATH).list,

    getById(id: string, workspaceId: string): Promise<DiagnosticOrder> {
      return transport.get<DiagnosticOrder>(resourcePath(BASE_PATH, id), {
        query: { workspaceId },
      })
    },

    create(payload: CreateDiagnosticOrderRequest): Promise<DiagnosticOrder> {
      return transport.post<DiagnosticOrder>(BASE_PATH, { body: payload })
    },

    /** Only the professional who placed it. */
    cancel(
      id: string,
      workspaceId: string,
      version: number
    ): Promise<DiagnosticOrder> {
      return transport.post<DiagnosticOrder>(
        `${resourcePath(BASE_PATH, id)}/cancel`,
        { body: { workspaceId, version } }
      )
    },
  }
}
