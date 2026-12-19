"use client"

import { ProvidersBoard } from "./providers-board"
import type { ProvidersBoardConfig } from "../types/providers-records"

const CONFIG: ProvidersBoardConfig = {
  resource: "healthcare-network/providers",
  title: "Providers",
  singular: "provider",
  statusField: "status",
  statusOptions: ["pending", "verified", "rejected"],
}

/** Verification: a register read from the admin API. */
export function ProvidersVerificationView() {
  return <ProvidersBoard config={CONFIG} />
}
