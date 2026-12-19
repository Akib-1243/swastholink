"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/clinical-safety",
  title: "Clinical safety",
  singular: "safety event",
  statusField: "status",
  statusOptions: ["open", "investigating", "resolved", "closed"],
}

/** Clinical Safety: a register read from the admin API. */
export function GovernanceClinicalSafetyView() {
  return <GovernanceBoard config={CONFIG} />
}
