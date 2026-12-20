import "server-only"
import type { Message, MessageThread, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { MESSAGE_THREADS_PER_PAGE } from "../utils/messaging-display"

export type MessageThreadsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<MessageThread> }
  | { readonly status: "error" }

export type MessageThreadResult =
  | {
      readonly status: "ok"
      readonly result: {
        readonly thread: MessageThread
        readonly messages: readonly Message[]
      }
    }
  | { readonly status: "error" }

/** The threads the signed-in account takes part in. */
export async function getMessageThreads(params: {
  page: number
}): Promise<MessageThreadsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.sharedServices.messaging.list({
      page: params.page,
      perPage: MESSAGE_THREADS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One thread of the signed-in account, with the messages sent. */
export async function getMessageThread(
  id: string
): Promise<MessageThreadResult> {
  try {
    const client = await createServerApiClient()
    const thread = await client.sharedServices.messaging.getById(id)
    const { data: messages } =
      await client.sharedServices.messaging.listMessages(id)
    return {
      status: "ok",
      result: { thread, messages: [...messages].reverse() },
    }
  } catch {
    return { status: "error" }
  }
}
