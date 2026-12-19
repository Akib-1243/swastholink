import type { MessageThread } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { messageTime, threadStatusLabel } from "../utils/messaging-display"

const MessageIcon = icons.message

export function MessageThreadCard({
  thread,
  unreadCount,
}: {
  readonly thread: MessageThread
  readonly unreadCount?: number
}) {
  const unread = typeof unreadCount === "number" && unreadCount > 0

  return (
    <Card
      className={
        unread
          ? "ui-feedback"
          : "ui-feedback"
      }
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <MessageIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-base leading-snug font-semibold break-words">
                {thread.subject}
              </h2>
            </CardTitle>
            <Badge variant="secondary">{threadStatusLabel(thread.status)}</Badge>
            {unread ? <Badge variant="default">{unreadCount} new</Badge> : null}
          </div>
          <CardDescription>
            {thread.lastMessageAt
              ? `Last message ${messageTime(thread.lastMessageAt)}`
              : "No messages yet"}
          </CardDescription>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:min-h-8 sm:w-auto"
            )}
            href={routes.messages.conversation(thread.id)}
          >
            Open conversation
            <icons.arrow aria-hidden="true" />
          </Link>
        </div>
      </CardHeader>
    </Card>
  )
}
