import { clampPageSize } from "@swastholink/contracts"
import type {
  Message,
  MessageThread,
  OffsetPage,
  PagePaginationParams,
  StartMessageThreadRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/shared-services/messaging"

type ThreadFilters = {
  workspaceId?: string
  patientId?: string
  status?: string
}

export function createSharedMessagingEndpoints(transport: Transport) {
  const step = (id: string, name: string, version: number) =>
    transport.post<MessageThread>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<MessageThread, ThreadFilters>(transport, BASE_PATH),

    start(body: StartMessageThreadRequest): Promise<MessageThread> {
      return transport.post<MessageThread>(BASE_PATH, { body })
    },

    /** Newest first. The first page marks the conversation as read. */
    listMessages(
      id: string,
      params: PagePaginationParams = {}
    ): Promise<OffsetPage<Message>> {
      return transport.get<OffsetPage<Message>>(
        `${resourcePath(BASE_PATH, id)}/messages`,
        { query: { ...params, perPage: clampPageSize(params.perPage) } }
      )
    },

    send(id: string, body: string): Promise<Message> {
      return transport.post<Message>(
        `${resourcePath(BASE_PATH, id)}/messages`,
        { body: { body } }
      )
    },

    close: (id: string, version: number) => step(id, "close", version),
    /** A professional leaves while another stays. */
    leave: (id: string, version: number) => step(id, "leave", version),
  }
}
