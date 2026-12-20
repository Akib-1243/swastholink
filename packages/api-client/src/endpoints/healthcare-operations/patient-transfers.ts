import type { PatientTransfer } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/transfer-management"

/**
 * The moves of a patient from one ward to another.
 *
 * A transfer is accepted or declined, then the move is completed, or the
 * request is cancelled.
 */
export function createPatientTransferEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "accept" | "decline" | "complete" | "cancel",
    version: number
  ) =>
    transport.post<PatientTransfer>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<PatientTransfer>(transport, BASE_PATH),

    /** The move is agreed. */
    accept: (id: string, version: number) => step(id, "accept", version),
    /** The move is not agreed. */
    decline: (id: string, version: number) => step(id, "decline", version),
    /** The patient has moved. */
    complete: (id: string, version: number) => step(id, "complete", version),
    /** The request is withdrawn. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
