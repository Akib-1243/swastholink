import type {
  ClinicalEntryDetails,
  MedicationReconciliationContent,
  MedicationReconciliationState,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "../clinical/entries"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/medication-management/medication-reconciliation"

export function createMedicationReconciliationEndpoints(transport: Transport) {
  return {
    ...createClinicalEntryEndpoints<
      MedicationReconciliationContent,
      MedicationReconciliationState
    >(transport, BASE_PATH),

    /** `version` is `record.version`. */
    complete(id: string, version: number) {
      return transport.post<
        ClinicalEntryDetails<MedicationReconciliationState>
      >(`${resourcePath(BASE_PATH, id)}/complete`, { body: { version } })
    },
  }
}
