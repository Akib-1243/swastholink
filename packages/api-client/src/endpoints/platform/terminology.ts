import type {
  TerminologyConcept,
  TerminologyNamespace,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/terminology/concepts"

/** Cached national terminology: ICD-11 MMS, LOINC, UCUM and the DGDA drug registry. */
export function createPlatformTerminologyEndpoints(transport: Transport) {
  return {
    search(params: {
      namespace: TerminologyNamespace
      q?: string
      limit?: number
    }): Promise<{ data: TerminologyConcept[] }> {
      const query: Record<string, string | number> = {
        namespace: params.namespace,
      }
      if (params.q !== undefined && params.q !== "") query.q = params.q
      if (params.limit !== undefined) query.limit = params.limit

      return transport.get<{ data: TerminologyConcept[] }>(BASE_PATH, { query })
    },
  }
}
