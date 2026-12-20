import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  ShrConnectorStatus,
  ShrSubmission,
  ShrSubmissionStatus,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/interoperability/shr"

function submissionPath(id: string): string {
  return `${BASE_PATH}/submissions/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * The outbound Shared Health Record connector (gap G-20). It stays disabled until DGHS approves an
 * endpoint, so `create` and `retry` answer 503 in the meantime.
 */
export function createInteroperabilityShrEndpoints(transport: Transport) {
  return {
    status(): Promise<ShrConnectorStatus> {
      return transport.get<ShrConnectorStatus>(`${BASE_PATH}/status`)
    },

    submissions: {
      list(
        params: PagePaginationParams & {
          patientId?: string
          workspaceId?: string
          status?: ShrSubmissionStatus
        } = {}
      ): Promise<OffsetPage<ShrSubmission>> {
        return transport.get<OffsetPage<ShrSubmission>>(
          `${BASE_PATH}/submissions`,
          {
            query: { ...params, perPage: clampPageSize(params.perPage) },
          }
        )
      },

      getById(id: string): Promise<ShrSubmission> {
        return transport.get<ShrSubmission>(submissionPath(id))
      },

      /** Sends a patient's records from one workspace to the SHR (503 while the connector is disabled). */
      create(body: {
        workspaceId: string
        patientId: string
      }): Promise<ShrSubmission> {
        return transport.post<ShrSubmission>(`${BASE_PATH}/submissions`, {
          body,
        })
      },

      /** Works while `status` is "failed". Check `status` in the answer. */
      retry(id: string): Promise<ShrSubmission> {
        return transport.post<ShrSubmission>(`${submissionPath(id)}/retry`)
      },
    },
  }
}
