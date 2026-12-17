import type {
  Consultation,
  CreateConsultationRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCareRecordEndpoints, createCareStep } from "./care-record"

const BASE_PATH = "/api/v1/consultations"

export function createCareConsultationsEndpoints(transport: Transport) {
  const step = createCareStep<Consultation>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<Consultation, CreateConsultationRequest>(
      transport,
      BASE_PATH
    ),
    complete: (id: string, version: number) => step(id, "complete", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
