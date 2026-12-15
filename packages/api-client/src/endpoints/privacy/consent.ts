import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ClinicalRecordKind,
  Consent,
  ConsentAction,
  ConsentDetails,
  ConsentPurpose,
  ConsentStatus,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/consents"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/** Either one kind of record or one single record. Only the patient can name a record. */
export type ConsentScopeInput = { action: ConsentAction } & (
  | { recordKind: ClinicalRecordKind; recordId?: never }
  | { recordId: string; recordKind?: never }
)

export type ConsentTerms = {
  patientId: string
  purpose: ConsentPurpose
  /** ISO 8601 with a time zone. Starts now when left out. */
  validFrom?: string
  validUntil: string
  scopes: readonly ConsentScopeInput[]
} & (
  | { recipientProfessionalId: string; recipientWorkspaceId?: never }
  | { recipientWorkspaceId: string; recipientProfessionalId?: never }
)

export function createPrivacyConsentEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        patientId?: string
        status?: ConsentStatus
      } = {}
    ): Promise<OffsetPage<Consent>> {
      return transport.get<OffsetPage<Consent>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<ConsentDetails> {
      return transport.get<ConsentDetails>(path(id))
    },

    /** The patient gives consent, on their own or in answer to `requestId`. */
    grant(
      body: ConsentTerms & { confirmed: true; requestId?: string }
    ): Promise<ConsentDetails> {
      return transport.post<ConsentDetails>(BASE_PATH, { body })
    },

    /** A connected provider asks the patient. */
    request(body: ConsentTerms): Promise<ConsentDetails> {
      return transport.post<ConsentDetails>(BASE_PATH, { body })
    },

    deny(id: string): Promise<ConsentDetails> {
      return transport.post<ConsentDetails>(`${path(id)}/deny`)
    },

    revoke(id: string): Promise<ConsentDetails> {
      return transport.post<ConsentDetails>(`${path(id)}/revoke`)
    },
  }
}
