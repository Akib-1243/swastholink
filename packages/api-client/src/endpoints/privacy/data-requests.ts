import type {
  DataRequestStatus,
  DataRequestType,
  DataSubjectRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/privacy/data-subject-requests"

export function createPrivacyDataRequestsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      DataSubjectRequest,
      { requestType?: DataRequestType; status?: DataRequestStatus }
    >(transport, BASE_PATH),

    /** An erasure request deletes nothing by itself; a person decides. */
    create(body: {
      requestType: DataRequestType
      patientId?: string | null
      details?: string | null
    }): Promise<DataSubjectRequest> {
      return transport.post<DataSubjectRequest>(BASE_PATH, { body })
    },
  }
}
