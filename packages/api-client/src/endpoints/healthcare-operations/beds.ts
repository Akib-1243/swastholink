import type { Bed } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/bed-management"

/**
 * The beds patients lie in.
 *
 * A bed is corrected while it is free, then a patient takes it and later
 * leaves it. The bed's own status says what may be done with it.
 */
export function createBedEndpoints(transport: Transport) {
  return {
    ...createResourceReader<Bed>(transport, BASE_PATH),

    /** The bed is corrected. */
    update: (
      id: string,
      version: number,
      changes: { code?: string; status?: string }
    ) =>
      transport.patch<Bed>(resourcePath(BASE_PATH, id), {
        body: { version, ...changes },
      }),

    /** A patient takes the bed. */
    assign: (id: string, version: number, stayId: string) =>
      transport.post<Bed>(`${resourcePath(BASE_PATH, id)}/assign`, {
        body: { version, stayId },
      }),

    /** The patient leaves the bed. */
    release: (id: string, version: number) =>
      transport.post<Bed>(`${resourcePath(BASE_PATH, id)}/release`, {
        body: { version },
      }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
