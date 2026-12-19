"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "system-connections",
  title: "FHIR endpoints",
  singular: "FHIR connection",
  statusField: "status",
  statusOptions: ["active", "revoked", "pending"],
  query: {"protocol": "fhir"},
}

/** FHIR: a register read from the admin API. */
export function IntegrationsFhirView() {
  return <InteroperabilityBoard config={CONFIG} />
}
