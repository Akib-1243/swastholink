import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/analytics/business-analytics"

type Filters = Record<string, string | undefined>

/**
 * Business analytics. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createAnalyticsBusinessAnalyticsEndpoints(
  transport: Transport
) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
  }
}
