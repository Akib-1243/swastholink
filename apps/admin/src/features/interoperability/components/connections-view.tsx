"use client"

import { InteroperabilityBoard } from "./interoperability-board"
import type { InteroperabilityBoardConfig } from "../types/interoperability-records"

const CONFIG: InteroperabilityBoardConfig = {
  resource: "system-connections",
  title: "Connections",
  singular: "connection",
  statusField: "status",
  statusOptions: ["active", "revoked", "pending"],
}

/** Connections: a register read from the admin API. */
export function IntegrationsConnectionsView() {
  return <InteroperabilityBoard config={CONFIG} />
}
