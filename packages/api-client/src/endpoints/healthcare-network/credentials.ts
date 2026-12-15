import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  CredentialType,
  OffsetPage,
  PagePaginationParams,
  ProfessionalCredential,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/professional-credentials"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkCredentialsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        status?: ProfessionalCredential["status"]
      } = {}
    ): Promise<OffsetPage<ProfessionalCredential>> {
      return transport.get<OffsetPage<ProfessionalCredential>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<ProfessionalCredential> {
      return transport.get<ProfessionalCredential>(path(id))
    },

    create(body: {
      issuer: string
      credentialType: CredentialType
      identifier: string
      expiresOn?: string | null
    }): Promise<ProfessionalCredential> {
      return transport.post<ProfessionalCredential>(BASE_PATH, { body })
    },

    /** Sends the credential to the reviewers. */
    submit(id: string): Promise<ProfessionalCredential> {
      return transport.post<ProfessionalCredential>(`${path(id)}/submit`)
    },
  }
}
