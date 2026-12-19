"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/quality-management",
  title: "Quality",
  singular: "quality record",
  statusField: "status",
  statusOptions: ["open", "in_progress", "closed"],
}

/** Quality: a register read from the admin API. */
export function GovernanceQualityView() {
  return <GovernanceBoard config={CONFIG} />
}
