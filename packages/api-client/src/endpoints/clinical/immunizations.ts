import type { ImmunizationContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical/immunizations"

export function createClinicalImmunizationsEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<
    ImmunizationContent,
    ImmunizationContent,
    ImmunizationContent,
    { encounterId?: string }
  >(transport, BASE_PATH)
}
