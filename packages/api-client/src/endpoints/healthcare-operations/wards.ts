import type { Ward } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/ward-management"

/**
 * The wards patients may be admitted to.
 *
 * A ward is corrected until it is closed. A closed ward is final.
 */
export function createWardEndpoints(transport: Transport) {
  return {
    ...createResourceReader<Ward>(transport, BASE_PATH),

    /** The ward is corrected. */
    update: (
      id: string,
      version: number,
      changes: {
        name?: string
        wardType?: string
        genderRule?: string
        status?: string
      }
    ) =>
      transport.patch<Ward>(resourcePath(BASE_PATH, id), {
        body: { version, ...changes },
      }),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
