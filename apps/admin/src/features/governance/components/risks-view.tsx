"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/risk-management",
  title: "Risks",
  singular: "risk",
  statusField: "status",
  statusOptions: ["open", "mitigating", "closed"],
}

/** Risks: a register read from the admin API. */
export function GovernanceRisksView() {
  return <GovernanceBoard config={CONFIG} />
}
