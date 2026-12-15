"use client"

import { useCallback } from "react"
import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { getAccountActivity } from "../api/get-account-activity"
import { AuditEventRow } from "./audit-event-row"

export function AccountActivityList({
  accountId,
}: {
  readonly accountId: string
}) {
  const loadPage = useCallback(
    (page: number) => getAccountActivity(accountId, page),
    [accountId]
  )

  return (
    <section className="space-y-3" aria-labelledby="account-activity-title">
      <h2 id="account-activity-title" className="font-semibold">
        Security activity
      </h2>
      <DirectoryPanel
        directory={useDirectory(loadPage)}
        renderRow={(event) => <AuditEventRow key={event.id} event={event} />}
      />
    </section>
  )
}
