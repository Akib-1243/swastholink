import type { AdmissionRequest } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/admission-management"

/**
 * The requests to admit a patient to a hospital.
 *
 * A request is approved or declined, then the patient is admitted, or the
 * request is cancelled. The person who asked for the admission does not
 * decide it.
 */
export function createAdmissionRequestEndpoints(transport: Transport) {
  const step = (
    id: string,
    name: "approve" | "decline" | "admit" | "cancel",
    version: number
  ) =>
    transport.post<AdmissionRequest>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<AdmissionRequest>(transport, BASE_PATH),

    /** The request is agreed. */
    approve: (id: string, version: number) => step(id, "approve", version),
    /** The request is not agreed. */
    decline: (id: string, version: number) => step(id, "decline", version),
    /** The patient is admitted into the stay named. */
    admit: (id: string, version: number, stayId: string) =>
      transport.post<AdmissionRequest>(`${resourcePath(BASE_PATH, id)}/admit`, {
        body: { version, stayId },
      }),
    /** The request is withdrawn. */
    cancel: (id: string, version: number) => step(id, "cancel", version),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
