"use client"

import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { useState } from "react"
import { useLoginHistory, useSecurityActivity } from "../hooks/use-activity"
import { ActivityEventList } from "./activity-event-list"

/** The signed-in account's security events and sign-in history. */
export function SecurityActivitySettings() {
  const [eventsPage, setEventsPage] = useState(1)
  const [historyPage, setHistoryPage] = useState(1)
  const events = useSecurityActivity(eventsPage)
  const history = useLoginHistory(historyPage)
  const eventsTotalPages = Math.max(
    1,
    Math.ceil(
      (events.data?.meta.total ?? 0) / (events.data?.meta.perPage ?? 20)
    )
  )
  const historyTotalPages = Math.max(
    1,
    Math.ceil(
      (history.data?.meta.total ?? 0) / (history.data?.meta.perPage ?? 20)
    )
  )

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Security activity"
        description="Review recent account security events and sign-in history."
      />
      <div className="grid gap-6 lg:grid-cols-2">
        <ActivityEventList
          title="Security events"
          description="Account and security changes recorded by the server."
          events={events.data?.data ?? []}
          page={eventsPage}
          totalPages={eventsTotalPages}
          onPage={setEventsPage}
          loading={events.isPending}
          failed={events.isError}
          isFetching={events.isFetching}
          refetch={() => void events.refetch()}
          emptyMessage="No recent security events recorded."
        />
        <ActivityEventList
          title="Sign-in history"
          description="Recent sign-in attempts on your account."
          events={history.data?.data ?? []}
          page={historyPage}
          totalPages={historyTotalPages}
          onPage={setHistoryPage}
          loading={history.isPending}
          failed={history.isError}
          isFetching={history.isFetching}
          refetch={() => void history.refetch()}
          emptyMessage="No sign-in history recorded."
        />
      </div>
    </Container>
  )
}
