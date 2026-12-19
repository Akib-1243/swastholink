import type { NursingNote } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/nursing-management"

/**
 * The nurses' notes about a patient during a shift.
 *
 * A note is never rewritten. It is amended, and the amendment says why.
 */
export function createNursingNoteEndpoints(transport: Transport) {
  return {
    ...createResourceReader<NursingNote>(transport, BASE_PATH),

    /** The note is amended, and the amendment says why. */
    amend: (id: string, version: number, body: string, reason: string) =>
      transport.post<NursingNote>(`${resourcePath(BASE_PATH, id)}/amendments`, {
        body: { version, body, reason },
      }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
