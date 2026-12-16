import type {
  PatientEngagementEvent,
  CreatePatientEngagementEventRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints } from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/patient-engagement"

export function createCareEngagementEndpoints(transport: Transport) {
  return {
    ...createCareRecordEndpoints<
      PatientEngagementEvent,
      CreatePatientEngagementEventRequest
    >(transport, BASE_PATH),
  }
}
