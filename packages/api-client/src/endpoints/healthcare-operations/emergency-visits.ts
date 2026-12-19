import type { EmergencyVisit } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/emergency-management"

/**
 * The arrivals at the emergency department.
 *
 * An arrival waits, is seen, and then the visit is over.
 */
export function createEmergencyVisitEndpoints(transport: Transport) {
  const step = (id: string, name: "start" | "complete", version: number) =>
    transport.post<EmergencyVisit>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<EmergencyVisit>(transport, BASE_PATH),

    /** The patient is seen. */
    start: (id: string, version: number) => step(id, "start", version),
    /** The visit is over. */
    complete: (id: string, version: number) => step(id, "complete", version),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
