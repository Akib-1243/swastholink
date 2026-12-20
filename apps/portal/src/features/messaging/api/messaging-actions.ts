import { apiClient } from "@/lib/api/client"
import type {
  Message,
  MessageThread,
  StartMessageThreadRequest,
} from "@swastholink/contracts"

/** Starts a new thread with the first message in it. */
export function createMessageThread(
  payload: StartMessageThreadRequest
): Promise<MessageThread> {
  return apiClient.sharedServices.messaging.start(payload)
}

/** Adds a message to a thread the account takes part in. */
export function replyToMessageThread(
  id: string,
  payload: { body: string }
): Promise<Message> {
  return apiClient.sharedServices.messaging.send(id, payload.body)
}
