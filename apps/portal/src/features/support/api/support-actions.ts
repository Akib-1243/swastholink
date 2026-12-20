import { apiClient } from "@/lib/api/client"
import type {
  CreateSupportTicketRequest,
  SupportMessage,
  SupportTicket,
} from "@swastholink/contracts"

/** Raises a new support ticket. */
export function createSupportTicket(
  payload: CreateSupportTicketRequest
): Promise<SupportTicket> {
  return apiClient.sharedServices.support.create(payload)
}

/** Adds a message to a ticket the account raised. */
export function replyToSupportTicket(
  id: string,
  payload: { body: string }
): Promise<SupportMessage> {
  return apiClient.sharedServices.support.addMessage(id, payload)
}
