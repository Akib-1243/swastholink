import { assertIdentifier } from "@swastholink/contracts"
import type {
  ClinicalEntryDetails,
  EncounterContent,
  EncounterState,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/encounters"

export function createClinicalEncountersEndpoints(transport: Transport) {
  return {
    ...createClinicalEntryEndpoints<
      EncounterContent,
      EncounterState,
      EncounterContent & { endedAt: string },
      Record<never, never>
    >(transport, BASE_PATH),

    /** Ends now when `endedAt` is left out. */
    complete(
      id: string,
      body: { version: number; endedAt?: string }
    ): Promise<ClinicalEntryDetails<EncounterState>> {
      return transport.post<ClinicalEntryDetails<EncounterState>>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/complete`,
        { body }
      )
    },
  }
}
