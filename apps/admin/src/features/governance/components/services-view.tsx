"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "service-catalog",
  title: "Services",
  singular: "service",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
}

/** Services: a register read from the admin API. */
export function GovernanceServicesView() {
  return <GovernanceBoard config={CONFIG} />
}
