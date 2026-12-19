"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "system-connections",
  title: "HL7 endpoints",
  singular: "HL7 connection",
  statusField: "status",
  statusOptions: ["active", "revoked", "pending"],
  query: {"protocol": "hl7"},
}

/** HL7: a register read from the admin API. */
export function IntegrationsHl7View() {
  return <InteroperabilityBoard config={CONFIG} />
}
