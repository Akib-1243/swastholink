import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/finance/commissions"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Commissions. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createFinanceCommissionsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) =>
      transport.post<T>(BASE_PATH, { body }),
    reverse: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/reverse`, {
        body: { ...extra, version },
      }),
    settle: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/settle`, {
        body: { ...extra, version },
      }),
  }
}
