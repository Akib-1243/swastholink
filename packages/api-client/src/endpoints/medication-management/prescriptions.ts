import type {
  AmendmentReason,
  ClinicalCorrection,
  ClinicalEntryDetails,
  ClinicalEntryTarget,
  PrescriptionChange,
  PrescriptionContent,
  PrescriptionState,
  PrescriptionVerification,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "../clinical/entries"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/prescriptions"

type PrescriptionDetails = ClinicalEntryDetails<PrescriptionState>

export function createMedicationPrescriptionsEndpoints(transport: Transport) {
  const { list, getById } = createClinicalEntryEndpoints<
    PrescriptionContent,
    PrescriptionState,
    PrescriptionChange,
    { workspaceId?: string }
  >(transport, BASE_PATH)

  return {
    list,
    getById,

    create(
      body: ClinicalEntryTarget & PrescriptionContent
    ): Promise<PrescriptionDetails> {
      return transport.post<PrescriptionDetails>(BASE_PATH, { body })
    },

    /** The lines cannot change once a pharmacy or the clinic has used them. */
    amend(
      id: string,
      body: ClinicalCorrection<PrescriptionChange>
    ): Promise<PrescriptionDetails> {
      return transport.post<PrescriptionDetails>(
        `${resourcePath(BASE_PATH, id)}/amendments`,
        { body }
      )
    },

    cancel(
      id: string,
      body: { version: number; reasonCode: AmendmentReason }
    ): Promise<PrescriptionDetails> {
      return transport.post<PrescriptionDetails>(
        `${resourcePath(BASE_PATH, id)}/cancel`,
        { body: { ...body, cancelled: true } }
      )
    },

    /** Read-only pharmacy check: the lines and whether the prescription may still be dispensed. */
    verify(id: string): Promise<PrescriptionVerification> {
      return transport.get<PrescriptionVerification>(
        `${resourcePath(BASE_PATH, id)}/verify`
      )
    },
  }
}
