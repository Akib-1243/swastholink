"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "synchronizations",
  title: "Monitoring",
  singular: "synchronization",
  statusField: "status",
  statusOptions: ["pending", "running", "completed", "failed"],
}

/** Monitoring: a register read from the admin API. */
export function IntegrationsMonitoringView() {
  return <InteroperabilityBoard config={CONFIG} />
}
