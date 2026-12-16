import type { ConditionContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical/conditions"

export function createClinicalConditionsEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<
    ConditionContent,
    ConditionContent,
    ConditionContent,
    Record<never, never>
  >(transport, BASE_PATH)
}
