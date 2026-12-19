"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "synchronizations",
  title: "Synchronization",
  singular: "synchronization",
  statusField: "status",
  statusOptions: ["pending", "running", "completed", "failed"],
}

/** Synchronization: a register read from the admin API. */
export function IntegrationsSynchronizationView() {
  return <InteroperabilityBoard config={CONFIG} />
}
