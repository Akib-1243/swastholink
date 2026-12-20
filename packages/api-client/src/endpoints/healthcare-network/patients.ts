import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  Patient,
  PatientIdentifier,
  PatientIdentifierType,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/patients"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkPatientsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { search?: string } = {}
    ): Promise<OffsetPage<Patient>> {
      return transport.get<OffsetPage<Patient>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<Patient> {
      return transport.get<Patient>(path(id))
    },

    getPhoto(id: string, workspaceId?: string) {
      return transport.get<{ jpegBase64: string | null }>(path(id) + "/photo", {
        query: workspaceId ? { workspaceId } : undefined,
      })
    },

    uploadPhoto(id: string, file: File) {
      const body = new FormData()
      body.set("photo", file)
      return transport.post<{ jpegBase64: string | null }>(
        path(id) + "/photo",
        { body }
      )
    },

    removePhoto(id: string) {
      return transport.delete<{ jpegBase64: string | null }>(
        path(id) + "/photo"
      )
    },

    /** Creates the signed-in user's own profile. */
    create(body: {
      displayName: string
      birthDate?: string | null
      administrativeGender?: Patient["administrativeGender"]
    }): Promise<Patient> {
      return transport.post<Patient>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        displayName?: string
        birthDate?: string | null
        administrativeGender?: Patient["administrativeGender"]
        version: number
      }
    ): Promise<Patient> {
      return transport.patch<Patient>(path(id), { body })
    },

    /** Masked list; the full value is never returned here. */
    identifiers(id: string): Promise<{ data: PatientIdentifier[] }> {
      return transport.get<{ data: PatientIdentifier[] }>(
        path(id) + "/identifiers"
      )
    },

    addIdentifier(
      id: string,
      body: {
        type: PatientIdentifierType
        value: string
        issuingCountry?: string
      }
    ): Promise<PatientIdentifier> {
      return transport.post<PatientIdentifier>(path(id) + "/identifiers", {
        body,
      })
    },

    revealIdentifier(
      id: string,
      identifierId: string
    ): Promise<{ value: string }> {
      return transport.get<{ value: string }>(
        `${path(id)}/identifiers/${assertIdentifier(identifierId)}/reveal`
      )
    },

    verifyIdentifier(
      id: string,
      identifierId: string,
      body: { method?: "document_seen" | "dghs" } = {}
    ): Promise<PatientIdentifier> {
      return transport.post<PatientIdentifier>(
        `${path(id)}/identifiers/${assertIdentifier(identifierId)}/verify`,
        { body }
      )
    },

    retireIdentifier(
      id: string,
      identifierId: string
    ): Promise<PatientIdentifier> {
      return transport.post<PatientIdentifier>(
        `${path(id)}/identifiers/${assertIdentifier(identifierId)}/retire`
      )
    },
  }
}
