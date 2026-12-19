import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/medical-response/dispatch"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Dispatch. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createMedicalResponseDispatchEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    assignments: <T = unknown>(body: Body) =>
      transport.post<T>(`${BASE_PATH}/assignments`, { body }),
  }
}
