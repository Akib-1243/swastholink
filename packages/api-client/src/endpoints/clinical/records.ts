import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  AmendmentReason,
  ClinicalRecordKind,
  OffsetPage,
  PagePaginationParams,
  PatientRecord,
  PatientRecordDetails,
  ClinicalRecordSignature,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/patient-records"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createClinicalRecordsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        patientId?: string
        recordKind?: ClinicalRecordKind
      } = {}
    ): Promise<OffsetPage<PatientRecord>> {
      return transport.get<OffsetPage<PatientRecord>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<PatientRecordDetails> {
      return transport.get<PatientRecordDetails>(path(id))
    },

    create(body: {
      patientId: string
      workspaceId: string
      recordKind: ClinicalRecordKind
      eventAt: string
    }): Promise<PatientRecordDetails> {
      return transport.post<PatientRecordDetails>(BASE_PATH, { body })
    },

    /** Corrects the time, or marks the record as entered in error. Earlier values are kept. */
    amend(
      id: string,
      body: { reasonCode: AmendmentReason; version: number } & (
        | { eventAt: string; enteredInError?: never }
        | { enteredInError: true; eventAt?: never }
      )
    ): Promise<PatientRecordDetails> {
      return transport.post<PatientRecordDetails>(`${path(id)}/amendments`, {
        body,
      })
    },

    /** Signs the current version of a clinical record. Stale versions answer 409. */
    sign(id: string, body: { version: number }): Promise<ClinicalRecordSignature> {
      return transport.post<ClinicalRecordSignature>(`${path(id)}/sign`, { body })
    },
  }
}
