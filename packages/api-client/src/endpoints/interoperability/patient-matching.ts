import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/interoperability/patient-matching"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Patient matching. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createInteroperabilityPatientMatchingEndpoints(
  transport: Transport
) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    candidates: <T = unknown>(body: Body) =>
      transport.post<T>(`${BASE_PATH}/candidates`, { body }),
    review: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/review`, {
        body: { ...extra, version },
      }),
  }
}
