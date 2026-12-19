"use client"

import { ProvidersBoard } from "./providers-board"
import type { ProvidersBoardConfig } from "../types/providers-records"

const CONFIG: ProvidersBoardConfig = {
  resource: "healthcare-network/providers",
  title: "Pending providers",
  singular: "provider",
  statusField: "status",
  query: {"status": "pending"},
}

/** Pending: a register read from the admin API. */
export function ProvidersPendingView() {
  return <ProvidersBoard config={CONFIG} />
}
