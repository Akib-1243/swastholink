import type { InpatientStay } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/inpatient-management"

/**
 * The stays patients have in a hospital.
 *
 * A stay is admitted, then the patient leaves or the stay does not happen.
 */
export function createInpatientStayEndpoints(transport: Transport) {
  return {
    ...createResourceReader<InpatientStay>(transport, BASE_PATH),

    /** The patient leaves the hospital. */
    discharge: (id: string, version: number, dischargeType?: string) =>
      transport.post<InpatientStay>(
        `${resourcePath(BASE_PATH, id)}/discharge`,
        {
          body: { version, dischargeType },
        }
      ),

    /** The stay does not happen. */
    cancel: (id: string, version: number) =>
      transport.post<InpatientStay>(`${resourcePath(BASE_PATH, id)}/cancel`, {
        body: { version },
      }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
