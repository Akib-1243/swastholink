"use client"

import type { AccountNotification } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useMarkNotificationRead } from "../hooks/use-mark-notification-read"
import {
  notificationCategoryLabel,
  notificationTime,
} from "../utils/notification-display"

export function NotificationCard({
  notification,
}: {
  readonly notification: AccountNotification
}) {
  const router = useRouter()
  const markRead = useMarkNotificationRead()
  const [message, setMessage] = useState("")

  async function markAsRead() {
    setMessage("")
    try {
      await markRead.mutateAsync(notification.id)
      router.refresh()
    } catch {
      setMessage("This notification could not be updated. Please try again.")
    }
  }

  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{notification.title}</h2>
          </CardTitle>
          <Badge variant="secondary">
            {notificationCategoryLabel(notification.category)}
          </Badge>
          {notification.readAt === null ? (
            <Badge variant="default">New</Badge>
          ) : null}
        </div>
        <CardDescription>{notification.body}</CardDescription>
        <p className="text-sm text-muted-foreground">
          {notificationTime(notification.createdAt)}
        </p>
        {notification.readAt === null ? (
          <div className="space-y-2">
            <Button
              type="button"
              variant="outline"
              onClick={markAsRead}
              disabled={markRead.isPending}
              className="min-h-11 sm:min-h-8"
            >
              {markRead.isPending ? "Working..." : "Mark as read"}
            </Button>
            {message ? (
              <p role="status" className="text-sm text-muted-foreground">
                {message}
              </p>
            ) : null}
          </div>
        ) : null}
      </CardHeader>
    </Card>
  )
}
