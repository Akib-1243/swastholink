"use client"

import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Button } from "@swastholink/ui/components/button"
import { MessageInbox } from "@swastholink/ui/components/message-inbox"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useState } from "react"
import { useNotifications } from "../hooks/use-notifications"

export function NotificationsInbox() {
  const [page, setPage] = useState(1)
  const { inbox, markRead } = useNotifications(page)

  if (inbox.isPending) {
    return (
      <div aria-label="Loading notifications" role="status">
        <Skeleton className="h-28 w-full" />
      </div>
    )
  }

  if (inbox.isError) {
    return (
      <Alert variant="destructive">
        <AlertDescription className="space-y-3">
          <p>Notifications could not be loaded.</p>
          <Button
            size="sm"
            variant="outline"
            onClick={() => void inbox.refetch()}
          >
            Try again
          </Button>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-4">
      {markRead.isError ? (
        <Alert variant="destructive">
          <AlertDescription>
            The notification could not be marked as read. Try again.
          </AlertDescription>
        </Alert>
      ) : null}
      <MessageInbox
        items={inbox.data.data}
        page={page}
        totalPages={Math.max(
          1,
          Math.ceil(inbox.data.meta.total / inbox.data.meta.perPage)
        )}
        pendingId={markRead.isPending ? markRead.variables : undefined}
        onRead={(id) => markRead.mutate(id)}
        onPage={setPage}
      />
    </div>
  )
}
