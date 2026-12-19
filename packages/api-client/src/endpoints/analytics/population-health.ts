import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/analytics/population-health"

type Filters = Record<string, string | undefined>

/**
 * Population health. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createAnalyticsPopulationHealthEndpoints(transport: Transport) {
  return {
    ...createResourceReader<unknown, Filters>(transport, BASE_PATH),
  }
}
