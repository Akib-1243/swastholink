import type {
  ObservationContent,
  ObservationState,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/observations"

export function createClinicalObservationsEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<ObservationContent, ObservationState>(
    transport,
    BASE_PATH
  )
}
