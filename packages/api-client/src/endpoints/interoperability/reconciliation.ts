import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/interoperability/reconciliation"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Reconciliation. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createInteroperabilityReconciliationEndpoints(
  transport: Transport
) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    resolve: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/resolve`, {
        body: { ...extra, version },
      }),
  }
}
