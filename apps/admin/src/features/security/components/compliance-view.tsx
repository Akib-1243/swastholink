"use client"

import { SecurityBoard } from "./security-board"
import type { SecurityBoardConfig } from "../types/security-records"

const CONFIG: SecurityBoardConfig = {
  resource: "governance/compliance",
  title: "Compliance",
  singular: "compliance record",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive"],
}

/** Compliance: a register read from the admin API. */
export function SecurityComplianceView() {
  return <SecurityBoard config={CONFIG} />
}
