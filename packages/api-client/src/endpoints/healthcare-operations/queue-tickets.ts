import type { QueueTicket } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/queue-management"

/**
 * The queues patients wait in.
 *
 * A ticket waits, is called, is seen, and then is done, skipped or cancelled.
 */
export function createQueueTicketEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "call" | "start" | "complete" | "skip" | "cancel",
    version: number
  ) =>
    transport.post<QueueTicket>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<QueueTicket>(transport, BASE_PATH),

    /** The patient is called to the room. */
    call: (id: string, version: number) => step(id, "call", version),
    /** The patient is seen. */
    start: (id: string, version: number) => step(id, "start", version),
    /** The patient has been seen. */
    complete: (id: string, version: number) => step(id, "complete", version),
    /** The patient is not seen. */
    skip: (id: string, version: number) => step(id, "skip", version),
    /** The ticket is withdrawn. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
