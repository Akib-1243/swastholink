"use client"

import { DirectoryPanel } from "@/components/shared"
import { useAccountActivity } from "../hooks/use-account-activity"
import { AuditEventRow } from "./audit-event-row"

export function AccountActivityList({
  accountId,
}: {
  readonly accountId: string
}) {
  return (
    <section className="space-y-3" aria-labelledby="account-activity-title">
      <h2 id="account-activity-title" className="font-semibold">
        Security activity
      </h2>
      <DirectoryPanel
        directory={useAccountActivity(accountId)}
        renderRow={(event) => <AuditEventRow key={event.id} event={event} />}
      />
    </section>
  )
}
