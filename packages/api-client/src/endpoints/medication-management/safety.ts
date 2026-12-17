import type {
  MedicationSafetyReview,
  CreateMedicationSafetyReviewRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type PrescriptionFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/medication-management/medication-safety"

export function createMedicationSafetyEndpoints(transport: Transport) {
  const step = createCareStep<MedicationSafetyReview>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      MedicationSafetyReview,
      CreateMedicationSafetyReviewRequest,
      PrescriptionFilters
    >(transport, BASE_PATH),
    /** Agrees with the alert. Correcting or cancelling the prescription is a separate call. */
    accept: (id: string, version: number) => step(id, "accept", version),
    override: (id: string, version: number, overrideReason: string) =>
      step(id, "override", version, { overrideReason }),
  }
}
