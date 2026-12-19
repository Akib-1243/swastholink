"use client"

import { ProvidersBoard } from "./providers-board"
import type { ProvidersBoardConfig } from "../types/providers-records"

const CONFIG: ProvidersBoardConfig = {
  resource: "healthcare-network/providers",
  title: "Verified providers",
  singular: "provider",
  statusField: "status",
  query: {"status": "verified"},
}

/** Verified: a register read from the admin API. */
export function ProvidersVerifiedView() {
  return <ProvidersBoard config={CONFIG} />
}
