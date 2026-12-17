import { apiClient } from "@/lib/api/client"
import type { AccountMessage, MessageThread } from "@swastholink/contracts"

/** Starts a new thread with the first message in it. */
export function createMessageThread(payload: {
  subject: string
  body: string
  patientId?: string
  workspaceId?: string
}): Promise<MessageThread> {
  return apiClient.sharedServices.messaging.createThread<MessageThread>(payload)
}

/** Adds a message to a thread the account takes part in. */
export function replyToMessageThread(
  id: string,
  payload: { body: string }
): Promise<AccountMessage> {
  return apiClient.sharedServices.messaging.reply<AccountMessage>(id, payload)
}
