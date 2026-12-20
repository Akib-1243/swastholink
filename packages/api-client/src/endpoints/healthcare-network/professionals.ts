import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  ProfessionCode,
  Professional,
  ProfessionalDetailsInput,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/professionals"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkProfessionalsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        professionCode?: ProfessionCode
        specialtyId?: string
        /** Only the signed-in user's own profile. */
        mine?: boolean
      } = {}
    ): Promise<OffsetPage<Professional>> {
      return transport.get<OffsetPage<Professional>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<Professional> {
      return transport.get<Professional>(path(id))
    },

    create(body: {
      publicName: string
      professionCode: ProfessionCode
      specialtyIds?: readonly string[]
    }): Promise<Professional> {
      return transport.post<Professional>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        publicName?: string
        professionCode?: ProfessionCode
        specialtyIds?: readonly string[]
        version: number
      } & ProfessionalDetailsInput
    ): Promise<Professional> {
      return transport.patch<Professional>(path(id), { body })
    },

    /** Platform reviewers only: takes the profile off the public site. */
    suspend(
      id: string,
      body: { version: number; reasonCode: GovernanceReasonCode }
    ): Promise<Professional> {
      return transport.post<Professional>(`${path(id)}/suspend`, { body })
    },

    /** Platform reviewers only: public again while a credential is valid. */
    restore(
      id: string,
      body: { version: number; reasonCode: GovernanceReasonCode }
    ): Promise<Professional> {
      return transport.post<Professional>(`${path(id)}/restore`, { body })
    },
  }
}

/** Reasons a platform decision may give; the server rejects any other. */
export type GovernanceReasonCode =
  | "policy_violation"
  | "security_review"
  | "user_request"
  | "resolved"
  | "cleanup"
  | "role_change"
  | "administrative"
