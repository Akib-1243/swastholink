"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "medication-management/medication-catalog",
  title: "Medications",
  singular: "medication",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
}

/** Medications: a register read from the admin API. */
export function GovernanceMedicationsView() {
  return <GovernanceBoard config={CONFIG} />
}
