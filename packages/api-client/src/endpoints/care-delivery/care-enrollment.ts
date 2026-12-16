import type {
  CareEnrollment,
  CreateCareEnrollmentRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints, createCareStep } from "./care-record"

const BASE_PATH = "/api/v1/care-delivery/care-enrollment"

export function createCareEnrollmentsEndpoints(transport: Transport) {
  const step = createCareStep<CareEnrollment>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<CareEnrollment, CreateCareEnrollmentRequest>(
      transport,
      BASE_PATH
    ),
    complete: (id: string, version: number) => step(id, "complete", version),
    withdraw: (id: string, version: number, endReasonCode: string) =>
      step(id, "withdraw", version, { endReasonCode }),
  }
}
