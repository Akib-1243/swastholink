"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "healthcare-packages",
  title: "Packages",
  singular: "package",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
}

/** Packages: a register read from the admin API. */
export function GovernancePackagesView() {
  return <GovernanceBoard config={CONFIG} />
}
