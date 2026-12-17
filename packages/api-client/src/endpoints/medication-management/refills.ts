import type {
  RefillRequest,
  CreateRefillRequestRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type PrescriptionFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/medication-management/refills"

export function createMedicationRefillsEndpoints(transport: Transport) {
  const step = createCareStep<RefillRequest>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      RefillRequest,
      CreateRefillRequestRequest,
      PrescriptionFilters
    >(transport, BASE_PATH),
    /** Only the prescriber's workspace; also `decline`. */
    approve: (id: string, version: number) => step(id, "approve", version),
    decline: (id: string, version: number, reasonCode: string) =>
      step(id, "decline", version, { reasonCode }),
    /** Only the person who asked. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
