"use client"

import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { getAuditEvents } from "../api/get-audit-events"
import { AuditEventRow } from "./audit-event-row"

export function AuditEventList() {
  return (
    <DirectoryPanel
      directory={useDirectory(getAuditEvents)}
      renderRow={(event) => <AuditEventRow key={event.id} event={event} />}
    />
  )
}
