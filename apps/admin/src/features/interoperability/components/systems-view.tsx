"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "external-systems",
  title: "Systems",
  singular: "external system",
  statusField: "status",
  statusOptions: ["active", "inactive"],
}

/** Systems: a register read from the admin API. */
export function IntegrationsSystemsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
