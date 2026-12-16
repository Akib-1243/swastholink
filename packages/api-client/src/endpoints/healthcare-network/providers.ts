import type {
  PublicationStatus,
  WorkspaceProviderProfile,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-network/providers"

export function createNetworkProvidersEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      WorkspaceProviderProfile,
      {
        workspaceId?: string
        search?: string
        publicationStatus?: PublicationStatus
      }
    >(transport, BASE_PATH),

    create(body: {
      workspaceId: string
      publicName: string
      summary?: string | null
    }): Promise<WorkspaceProviderProfile> {
      return transport.post<WorkspaceProviderProfile>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        publicName?: string
        summary?: string | null
        publicationStatus?: PublicationStatus
        version: number
      }
    ): Promise<WorkspaceProviderProfile> {
      return transport.patch<WorkspaceProviderProfile>(
        resourcePath(BASE_PATH, id),
        { body }
      )
    },
  }
}
