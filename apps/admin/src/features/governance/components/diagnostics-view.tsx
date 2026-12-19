"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "test-catalog",
  title: "Diagnostic catalogue",
  singular: "test",
  statusField: "status",
  statusOptions: ["active", "inactive"],
}

/** Diagnostics: a register read from the admin API. */
export function GovernanceDiagnosticsView() {
  return <GovernanceBoard config={CONFIG} />
}
