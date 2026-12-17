import type {
  CreateMedicationRequest,
  Medication,
  UpdateMedicationRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/medication-management/medication-catalog"

/** Everyone who is signed in reads the list. Only its maintainers change it. */
export function createMedicationCatalogEndpoints(transport: Transport) {
  return {
    ...createResourceReader<Medication, { search?: string; status?: string }>(
      transport,
      BASE_PATH
    ),

    create(body: CreateMedicationRequest): Promise<Medication> {
      return transport.post<Medication>(BASE_PATH, { body })
    },

    /** `status: "retired"` takes it off the list. */
    update(id: string, body: UpdateMedicationRequest): Promise<Medication> {
      return transport.patch<Medication>(resourcePath(BASE_PATH, id), { body })
    },
  }
}
