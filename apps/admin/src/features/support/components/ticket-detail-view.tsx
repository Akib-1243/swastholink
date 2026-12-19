"use client"

import { SupportRecordPanel } from "./record-panel"
import type { SupportAction } from "../types/support-records"

const ACTIONS: readonly SupportAction[] = []

/** Tickets detail: one record read from the admin API. */
export function SupportTicketDetailView() {
  return (
    <SupportRecordPanel
      resource="shared-services/support"
      singular="ticket"
      statusField="status"
      actions={ACTIONS}
    />
  )
}
