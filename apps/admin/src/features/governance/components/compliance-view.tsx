"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/compliance",
  title: "Compliance",
  singular: "compliance record",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive"],
}

/** Compliance: a register read from the admin API. */
export function GovernanceComplianceView() {
  return <GovernanceBoard config={CONFIG} />
}
