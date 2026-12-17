import type {
  CommunicationPreference,
  SetCommunicationPreferenceRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/shared-services/communication"

export function createSharedCommunicationEndpoints(transport: Transport) {
  return {
    /** Only the choices the user made. */
    ...createResourceReader<CommunicationPreference>(transport, BASE_PATH),

    /** Replaces the earlier choice for the same category and channel. */
    set(
      body: SetCommunicationPreferenceRequest
    ): Promise<CommunicationPreference> {
      return transport.post<CommunicationPreference>(BASE_PATH, { body })
    },
  }
}
