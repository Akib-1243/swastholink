import type {
  CreateSpecimenRequest,
  Specimen,
  SpecimenEvent,
} from "@swastholink/contracts"
import { resourcePath } from "../resource"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
  type DiagnosticWorkFilters,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/diagnostics/specimen-management"

export function createDiagnosticsSpecimensEndpoints(transport: Transport) {
  const step = createCareStep<Specimen>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      Specimen,
      CreateSpecimenRequest,
      DiagnosticWorkFilters
    >(transport, BASE_PATH),
    /** Now, when `collectedAt` is empty. */
    collect: (id: string, version: number, collectedAt?: string) =>
      step(id, "collect", version, { collectedAt }),
    receive: (id: string, version: number) => step(id, "receive", version),
    reject: (id: string, version: number, reasonCode: string) =>
      step(id, "reject", version, { reasonCode }),
    discard: (id: string, version: number) => step(id, "discard", version),
    /** The event chain of one specimen, oldest first (gap G-18). */
    events: (
      id: string
    ): Promise<{ readonly data: readonly SpecimenEvent[] }> =>
      transport.get<{ readonly data: readonly SpecimenEvent[] }>(
        `${resourcePath(BASE_PATH, id)}/events`
      ),
    /** Accession search within what the caller may read (gap G-18). */
    search: (
      accession: string
    ): Promise<{ readonly data: readonly Specimen[] }> =>
      transport.get<{ readonly data: readonly Specimen[] }>(
        `${BASE_PATH}/search`,
        {
          query: { accession },
        }
      ),
  }
}
