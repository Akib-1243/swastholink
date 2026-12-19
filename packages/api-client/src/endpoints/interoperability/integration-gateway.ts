import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/interoperability/integration-gateway"

type Body = Readonly<Record<string, unknown>>
type Filters = Record<string, string | undefined>

/**
 * Integration gateway. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createInteroperabilityIntegrationGatewayEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
    create: <T = unknown>(body: Body) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
