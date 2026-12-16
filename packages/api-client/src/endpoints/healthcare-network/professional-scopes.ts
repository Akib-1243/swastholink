import type {
  ProfessionalScope,
  ProfessionalScopeCode,
  ProfessionalScopeStatus,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-network/professional-scopes"

export function createNetworkProfessionalScopesEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      ProfessionalScope,
      {
        professionalId?: string
        scopeCode?: ProfessionalScopeCode
        status?: ProfessionalScopeStatus
      }
    >(transport, BASE_PATH),

    /** Allows nothing until a reviewer approves it. */
    request(body: {
      scopeCode: ProfessionalScopeCode
      specialtyId?: string | null
    }): Promise<ProfessionalScope> {
      return transport.post<ProfessionalScope>(BASE_PATH, { body })
    },

    approve(
      id: string,
      version: number,
      validUntil?: string
    ): Promise<ProfessionalScope> {
      return transport.patch<ProfessionalScope>(resourcePath(BASE_PATH, id), {
        body: { status: "approved", version, validUntil },
      })
    },

    /** A reviewer refuses or withdraws it, or the professional gives it up. */
    revoke(id: string, version: number): Promise<ProfessionalScope> {
      return transport.patch<ProfessionalScope>(resourcePath(BASE_PATH, id), {
        body: { status: "revoked", version },
      })
    },
  }
}
