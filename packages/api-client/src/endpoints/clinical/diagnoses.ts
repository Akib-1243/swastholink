import type { DiagnosisContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/diagnoses"

export function createClinicalDiagnosesEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<DiagnosisContent>(transport, BASE_PATH)
}
