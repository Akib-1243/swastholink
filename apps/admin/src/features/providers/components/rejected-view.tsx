"use client"

import { ProvidersBoard } from "./providers-board"
import type { ProvidersBoardConfig } from "../types/providers-records"

const CONFIG: ProvidersBoardConfig = {
  resource: "healthcare-network/providers",
  title: "Rejected providers",
  singular: "provider",
  statusField: "status",
  query: {"status": "rejected"},
}

/** Rejected: a register read from the admin API. */
export function ProvidersRejectedView() {
  return <ProvidersBoard config={CONFIG} />
}
