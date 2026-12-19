"use client"

import { ProvidersRecordPanel } from "./record-panel"
import type { ProvidersAction } from "../types/providers-records"

const ACTIONS: readonly ProvidersAction[] = []

/** Providers detail: one record read from the admin API. */
export function ProviderDetailView() {
  return (
    <ProvidersRecordPanel
      resource="healthcare-network/providers"
      singular="provider"
      statusField="status"
      actions={ACTIONS}
    />
  )
}
