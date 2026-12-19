import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/content-management/announcements"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Announcements. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createContentManagementAnnouncementsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) =>
      transport.post<T>(BASE_PATH, { body }),
    update: <T = unknown>(id: string, version: number, changes: Body = {}) =>
      transport.patch<T>(resourcePath(BASE_PATH, id), {
        body: { ...changes, version },
      }),
    archive: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/archive`, {
        body: { ...extra, version },
      }),
    publish: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/publish`, {
        body: { ...extra, version },
      }),
  }
}
