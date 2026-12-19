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
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useMarkNotificationRead } from "../hooks/use-mark-notification-read"
import {
  notificationCategoryLabel,
  notificationTime,
} from "../utils/notification-display"

const BellIcon = icons.bell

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
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <BellIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
                {notification.title}
              </h2>
            </CardTitle>
            <Badge variant="secondary">
              {notificationCategoryLabel(notification.category)}
            </Badge>
            {notification.readAt === null ? (
              <Badge variant="default">New</Badge>
            ) : null}
          </div>
          <CardDescription className="break-words leading-relaxed">
            {notification.body}
          </CardDescription>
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
                className="min-h-11 w-full sm:min-h-8 sm:w-auto"
              >
                {markRead.isPending ? "Working..." : "Mark as read"}
              </Button>
              {message ? (
                <p
                  role="status"
                  className="rounded-lg bg-destructive/10 p-3 text-sm text-destructive"
                >
                  {message}
                </p>
              ) : null}
            </div>
          ) : null}
        </div>
      </CardHeader>
    </Card>
  )
}
