import type { AllergyContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/allergies"

export function createClinicalAllergiesEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<
    AllergyContent,
    AllergyContent,
    AllergyContent,
    Record<never, never>
  >(transport, BASE_PATH)
}
