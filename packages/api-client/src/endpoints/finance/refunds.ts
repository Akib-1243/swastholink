import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/finance/refunds"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Refunds. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createFinanceRefundsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) => transport.post<T>(BASE_PATH, { body }),
    approve: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/approve`, {
        body: { ...extra, version },
      }),
    decline: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/decline`, {
        body: { ...extra, version },
      }),
    /** Marks a refund as paid back. Announces payment.refunded on the server. */
    complete: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/complete`, {
        body: { ...extra, version },
      }),
  }
}
