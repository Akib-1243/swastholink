"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "discovery/tests",
  title: "Tests",
  singular: "test",
  statusField: "status",
  statusOptions: ["active", "inactive"],
}

/** Tests: a register read from the admin API. */
export function GovernanceTestsView() {
  return <GovernanceBoard config={CONFIG} />
}
