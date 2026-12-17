import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  DataSubjectRequest,
  DataSubjectRequestStatus,
  DataSubjectRequestType,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/privacy/data-subject-requests"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * The data-subject requests of the signed-in account.
 *
 * A request is opened and read. It is never amended by the person who
 * raised it, so there is no update call here.
 */
export function createPrivacyDataSubjectRequestEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        status?: DataSubjectRequestStatus
        requestType?: DataSubjectRequestType
      } = {}
    ): Promise<OffsetPage<DataSubjectRequest>> {
      return transport.get<OffsetPage<DataSubjectRequest>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<DataSubjectRequest> {
      return transport.get<DataSubjectRequest>(path(id))
    },

    /** Raises one request. The owner is always the signed-in account. */
    create(body: {
      patientId?: string | null
      requestType: DataSubjectRequestType
      note?: string | null
    }): Promise<DataSubjectRequest> {
      return transport.post<DataSubjectRequest>(BASE_PATH, { body })
    },

    /**
     * Answers the request and closes it.
     *
     * This is the job of the staff who handle privacy requests, not of the
     * person who raised it.
     */
    complete(
      id: string,
      body: { reasonCode?: string | null } = {}
    ): Promise<DataSubjectRequest> {
      return transport.post<DataSubjectRequest>(`${path(id)}/complete`, {
        body,
      })
    },

    /** Refuses the request. A refusal needs a reason. */
    refuse(
      id: string,
      body: { reasonCode: string }
    ): Promise<DataSubjectRequest> {
      return transport.post<DataSubjectRequest>(`${path(id)}/refuse`, { body })
    },
  }
}
