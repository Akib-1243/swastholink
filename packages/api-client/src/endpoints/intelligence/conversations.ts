import type { AiConversation } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/intelligence/conversations"

/**
 * The conversations a person is having with the assistant.
 *
 * A conversation belongs to the person who started it. Archiving keeps the
 * conversation as part of the record of what was said.
 */
export function createIntelligenceConversationsEndpoints(transport: Transport) {
  return {
    /** The conversation is finished and kept as part of the record. */
    archive: (id: string, version: number): Promise<AiConversation> =>
      transport.post<AiConversation>(`${resourcePath(BASE_PATH, id)}/archive`, {
        body: { version },
      }),
  }
}
