"use client"

import { DirectoryPanel } from "@/components/shared"
import { useAuditEvents } from "../hooks/use-audit-events"
import { AuditEventRow } from "./audit-event-row"

export function AuditEventList() {
  return (
    <DirectoryPanel
      directory={useAuditEvents()}
      renderRow={(event) => <AuditEventRow key={event.id} event={event} />}
    />
  )
}
