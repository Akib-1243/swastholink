import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ExternalSystem,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/external-systems"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/** For people who manage the workspace. */
export function createInteropSystemsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { workspaceId?: string } = {}
    ): Promise<OffsetPage<ExternalSystem>> {
      return transport.get<OffsetPage<ExternalSystem>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<ExternalSystem> {
      return transport.get<ExternalSystem>(path(id))
    },

    create(body: {
      workspaceId: string
      name: string
      systemKey: string
      adapterType: "fhir_r4"
    }): Promise<ExternalSystem> {
      return transport.post<ExternalSystem>(BASE_PATH, { body })
    },

    /** Only the named mappings change. `patientId: null` ends one. */
    update(
      id: string,
      body: {
        version: number
        name?: string
        patientMappings?: {
          externalPatientKey: string
          patientId: string | null
        }[]
      }
    ): Promise<ExternalSystem> {
      return transport.patch<ExternalSystem>(path(id), { body })
    },

    /** Final. Also revokes its connection. */
    disable(id: string): Promise<ExternalSystem> {
      return transport.post<ExternalSystem>(`${path(id)}/disable`)
    },
  }
}
