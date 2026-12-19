import type { CriticalCareStay } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/critical-care"

/**
 * The time patients spend in critical care.
 *
 * A critical care stay begins and, once, ends.
 */
export function createCriticalCareStayEndpoints(transport: Transport) {
  return {
    ...createResourceReader<CriticalCareStay>(transport, BASE_PATH),

    /** The patient leaves critical care. */
    end: (id: string, version: number) =>
      transport.post<CriticalCareStay>(`${resourcePath(BASE_PATH, id)}/end`, {
        body: { version },
      }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
