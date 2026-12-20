import type { OutpatientVisit } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/outpatient-management"

/**
 * The visits patients make to an outpatient department.
 *
 * A visit waits, is started, and then either finishes or does not go ahead.
 * The disposition says where the patient went afterwards.
 */
export function createOutpatientVisitEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "start" | "complete" | "cancel",
    body: Record<string, unknown>
  ) =>
    transport.post<OutpatientVisit>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body,
    })

  return {
    ...createResourceReader<OutpatientVisit>(transport, BASE_PATH),

    /** The patient is seen. */
    start: (id: string, version: number, disposition?: string) =>
      step(id, "start", { version, disposition }),

    /** The visit is over. */
    complete: (id: string, version: number, disposition?: string) =>
      step(id, "complete", { version, disposition }),

    /** The visit does not go ahead. */
    cancel: (id: string, version: number, disposition?: string) =>
      step(id, "cancel", { version, disposition }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
