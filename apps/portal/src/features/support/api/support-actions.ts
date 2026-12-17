import { apiClient } from "@/lib/api/client"
import type { SupportMessage, SupportTicket } from "@swastholink/contracts"

/** Raises a new support ticket. */
export function createSupportTicket(payload: {
  category: string
  subject: string
  body: string
  workspaceId?: string
}): Promise<SupportTicket> {
  return apiClient.sharedServices.support.createTicket<SupportTicket>(payload)
}

/** Adds a message to a ticket the account raised. */
export function replyToSupportTicket(
  id: string,
  payload: { body: string }
): Promise<SupportMessage> {
  return apiClient.sharedServices.support.reply<SupportMessage>(id, payload)
}
