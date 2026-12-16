import type {
  MedicationAdministration,
  CreateMedicationAdministrationRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type PrescriptionFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/medication-management/medication-administration"

export function createMedicationAdministrationEndpoints(transport: Transport) {
  const step = createCareStep<MedicationAdministration>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      MedicationAdministration,
      CreateMedicationAdministrationRequest,
      PrescriptionFilters
    >(transport, BASE_PATH),
    give: (id: string, version: number) => step(id, "give", version),
    miss: (id: string, version: number, reasonCode: string) =>
      step(id, "miss", version, { reasonCode }),
    refuse: (id: string, version: number, reasonCode: string) =>
      step(id, "refuse", version, { reasonCode }),
    markInError: (id: string, version: number, reasonCode: string) =>
      step(id, "mark-in-error", version, { reasonCode }),
  }
}
