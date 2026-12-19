"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "interoperability/integration-gateway",
  title: "Mappings",
  singular: "mapping",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive"],
}

/** Mappings: a register read from the admin API. */
export function IntegrationsMappingsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
