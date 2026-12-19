import { assertIdentifier } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/shared-services/workflow"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Workflow. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createSharedServicesWorkflowEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) =>
      transport.post<T>(BASE_PATH, { body }),
    cancel: <T = unknown>(id: string, version: number, extra: Body = {}) =>
      transport.post<T>(`${resourcePath(BASE_PATH, id)}/cancel`, {
        body: { ...extra, version },
      }),
    completeStep: <T = unknown>(id: string, stepId: string, version: number) =>
      transport.post<T>(
        `${resourcePath(BASE_PATH, id)}/steps/${encodeURIComponent(assertIdentifier(stepId))}/complete`,
        { body: { version } }
      ),
  }
}
