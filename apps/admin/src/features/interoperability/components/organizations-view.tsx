"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "interoperability/external-organizations",
  title: "External organizations",
  singular: "external organization",
  statusField: "status",
  statusOptions: ["active", "inactive"],
}

/** Organizations: a register read from the admin API. */
export function IntegrationsOrganizationsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
