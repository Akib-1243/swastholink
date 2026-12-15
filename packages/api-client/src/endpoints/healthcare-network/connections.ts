import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  PatientConnection,
  PatientConnectionStatus,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/patient-connections"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkConnectionsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        patientId?: string
        workspaceId?: string
        status?: PatientConnectionStatus
      } = {}
    ): Promise<OffsetPage<PatientConnection>> {
      return transport.get<OffsetPage<PatientConnection>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<PatientConnection> {
      return transport.get<PatientConnection>(path(id))
    },

    /** From the patient or the provider; the other side answers. */
    create(
      body: { patientId: string } & (
        | { professionalId: string; workspaceId?: never }
        | { workspaceId: string; professionalId?: never }
      )
    ): Promise<PatientConnection> {
      return transport.post<PatientConnection>(BASE_PATH, { body })
    },

    accept(id: string): Promise<PatientConnection> {
      return transport.post<PatientConnection>(`${path(id)}/accept`)
    },

    reject(id: string): Promise<PatientConnection> {
      return transport.post<PatientConnection>(`${path(id)}/reject`)
    },

    /** Also withdraws an unanswered request. Consents stay as they are. */
    disconnect(id: string): Promise<PatientConnection> {
      return transport.post<PatientConnection>(`${path(id)}/disconnect`)
    },
  }
}
