"use client"

import { IntegrationBoard } from "./interoperability-board"
import type { IntegrationBoardConfig } from "../types/records"

const CONFIG: IntegrationBoardConfig = {
  resource: "interoperability/integration-gateway",
  title: "Mappings",
  singular: "mapping",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive"],
}

export function IntegrationMappingsView() {
  return <IntegrationBoard config={CONFIG} />
}
