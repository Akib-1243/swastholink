"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/assurance",
  title: "Assurance",
  singular: "assurance case",
  statusField: "status",
  statusOptions: ["open", "in_progress", "closed"],
}

/** Assurance: a register read from the admin API. */
export function GovernanceAssuranceView() {
  return <GovernanceBoard config={CONFIG} />
}
