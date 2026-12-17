import { clampPageSize } from "@swastholink/contracts"
import type {
  ContactMessage,
  ContactTopic,
  CreateSupportMessageRequest,
  CreateSupportTicketRequest,
  HandleContactMessageRequest,
  OffsetPage,
  PagePaginationParams,
  SendContactMessageRequest,
  SupportMessage,
  SupportTicket,
  SupportTicketDetail,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/shared-services/support"
const CONTACT_PATH = `${BASE_PATH}/contact-messages`

type TicketFilters = { status?: string; priority?: string; category?: string }

export function createSharedSupportEndpoints(transport: Transport) {
  const step = (id: string, name: string, version: number) =>
    transport.post<SupportTicket>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<SupportTicket, TicketFilters>(transport, BASE_PATH),

    /** With its newest messages. */
    getById(id: string): Promise<SupportTicketDetail> {
      return transport.get<SupportTicketDetail>(resourcePath(BASE_PATH, id))
    },

    create(body: CreateSupportTicketRequest): Promise<SupportTicket> {
      return transport.post<SupportTicket>(BASE_PATH, { body })
    },

    addMessage(
      id: string,
      body: CreateSupportMessageRequest
    ): Promise<SupportMessage> {
      return transport.post<SupportMessage>(
        `${resourcePath(BASE_PATH, id)}/messages`,
        { body }
      )
    },

    escalate: (id: string, version: number) => step(id, "escalate", version),
    resolve: (id: string, version: number) => step(id, "resolve", version),
    close: (id: string, version: number) => step(id, "close", version),

    /** Public. Five an hour from one address. */
    sendContactMessage(
      body: SendContactMessageRequest
    ): Promise<{ readonly status: "accepted" }> {
      return transport.post<{ readonly status: "accepted" }>(CONTACT_PATH, {
        body,
      })
    },

    listContactMessages(
      params: PagePaginationParams & {
        status?: ContactMessage["status"]
        topic?: ContactTopic
      } = {}
    ): Promise<OffsetPage<ContactMessage>> {
      return transport.get<OffsetPage<ContactMessage>>(CONTACT_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    handleContactMessage(
      id: string,
      body: HandleContactMessageRequest
    ): Promise<ContactMessage> {
      return transport.post<ContactMessage>(
        `${resourcePath(CONTACT_PATH, id)}/handle`,
        { body }
      )
    },
  }
}
