import type {
  AffiliationStatus,
  AffiliationType,
  ProfessionalAffiliation,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-network/professional-practice"

export type AffiliationDetails = {
  facilityId?: string | null
  departmentId?: string | null
  affiliationType?: AffiliationType
  startsOn?: string | null
  endsOn?: string | null
}

export function createNetworkProfessionalPracticeEndpoints(
  transport: Transport
) {
  return {
    ...createResourceReader<
      ProfessionalAffiliation,
      {
        workspaceId?: string
        professionalId?: string
        facilityId?: string
        status?: AffiliationStatus
      }
    >(transport, BASE_PATH),

    /** The workspace still has to confirm it. */
    request(
      body: AffiliationDetails & {
        workspaceId: string
        affiliationType: AffiliationType
      }
    ): Promise<ProfessionalAffiliation> {
      return transport.post<ProfessionalAffiliation>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: AffiliationDetails & { version: number }
    ): Promise<ProfessionalAffiliation> {
      return transport.patch<ProfessionalAffiliation>(
        resourcePath(BASE_PATH, id),
        { body }
      )
    },

    confirm(id: string, version: number): Promise<ProfessionalAffiliation> {
      return transport.patch<ProfessionalAffiliation>(
        resourcePath(BASE_PATH, id),
        { body: { status: "active", version } }
      )
    },

    end(
      id: string,
      version: number,
      endsOn?: string
    ): Promise<ProfessionalAffiliation> {
      return transport.patch<ProfessionalAffiliation>(
        resourcePath(BASE_PATH, id),
        { body: { status: "ended", version, endsOn } }
      )
    },
  }
}
