"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/governance-records"

const CONFIG: GovernanceBoardConfig = {
  resource: "platform/master-data",
  title: "Countries",
  singular: "master data entry",
  statusField: "status",
  statusOptions: ["active", "inactive"],
  query: {"category": "country"},
}

/** Countries: a register read from the admin API. */
export function GovernanceCountriesView() {
  return <GovernanceBoard config={CONFIG} />
}
