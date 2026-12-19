import type {
  BloodCrossmatch,
  BloodRequest,
  BloodUnit,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/blood-services"

/**
 * The units of blood, the requests for them, and the tests that join them.
 *
 * A unit begins in quarantine, is screened into the pool, is reserved for a
 * request, is issued, and is transfused. A unit that is not wanted goes back
 * to the pool, and one that is no longer usable is discarded.
 */
export function createBloodServiceEndpoints(transport: Transport) {
  return {
    /** The blood records of the workspaces the actor may read. */
    ...createResourceReader<BloodRequest>(transport, BASE_PATH),

    /** A new unit of blood. */
    createUnit(body: {
      workspaceId: string
      unitCode: string
      component: string
      bloodGroup: string
      rh: string
      collectedAt: string
      expiresAt: string
    }): Promise<BloodUnit> {
      return transport.post<BloodUnit>(`${BASE_PATH}/units`, { body })
    },

    /** The unit goes back to the pool. */
    releaseUnit: (unitId: string, version: number) =>
      transport.post<BloodUnit>(
        `${BASE_PATH}/units/${encodeURIComponent(unitId)}/release`,
        { body: { version } }
      ),

    /** The unit is no longer usable. */
    discardUnit: (unitId: string, version: number) =>
      transport.post<BloodUnit>(
        `${BASE_PATH}/units/${encodeURIComponent(unitId)}/discard`,
        { body: { version } }
      ),

    /** A unit is matched to a request, and is held for it. */
    match: (id: string, version: number, unitId: string, result?: string) =>
      transport.post<BloodRequest>(`${resourcePath(BASE_PATH, id)}/match`, {
        body: { version, unitId, result },
      }),

    /** The matched unit is issued to the patient. */
    issue: (id: string, version: number, crossmatchId: string) =>
      transport.post<BloodRequest>(`${resourcePath(BASE_PATH, id)}/issue`, {
        body: { version, crossmatchId },
      }),

    /** The transfusion is done. */
    complete: (id: string, version: number) =>
      transport.post<BloodRequest>(`${resourcePath(BASE_PATH, id)}/complete`, {
        body: { version },
      }),

    /** The request is not wanted. */
    cancel: (id: string, version: number) =>
      transport.post<BloodRequest>(`${resourcePath(BASE_PATH, id)}/cancel`, {
        body: { version },
      }),

    /** The unit is transfused to the patient. */
    transfuse: (crossmatchId: string, version: number) =>
      transport.post<BloodCrossmatch>(
        `${BASE_PATH}/crossmatches/${encodeURIComponent(crossmatchId)}/transfuse`,
        { body: { version } }
      ),

    /** The unit goes back to the bank. */
    return: (crossmatchId: string, version: number) =>
      transport.post<BloodCrossmatch>(
        `${BASE_PATH}/crossmatches/${encodeURIComponent(crossmatchId)}/return`,
        { body: { version } }
      ),
    /** Asks for blood for a patient; the server checks who may and where. */
    createRequest: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
