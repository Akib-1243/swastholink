import type {
  MedicationDispense,
  CreateMedicationDispenseRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type PrescriptionFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/medication-management/medication-dispensing"

export function createMedicationDispensingEndpoints(transport: Transport) {
  const step = createCareStep<MedicationDispense>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      MedicationDispense,
      CreateMedicationDispenseRequest,
      PrescriptionFilters
    >(transport, BASE_PATH),
    /** The returned amount may be dispensed again. */
    return: (id: string, version: number) => step(id, "return", version),
    markInError: (id: string, version: number) =>
      step(id, "mark-in-error", version),
  }
}
