import type { MessageThread } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import { messageTime, threadStatusLabel } from "../utils/messaging-display"

export function MessageThreadCard({
  thread,
  unreadCount,
}: {
  readonly thread: MessageThread
  readonly unreadCount?: number
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{thread.subject}</h2>
          </CardTitle>
          <Badge variant="secondary">{threadStatusLabel(thread.status)}</Badge>
          {unreadCount && unreadCount > 0 ? (
            <Badge variant="default">{unreadCount} new</Badge>
          ) : null}
        </div>
        <CardDescription>
          {thread.lastMessageAt
            ? `Last message ${messageTime(thread.lastMessageAt)}`
            : "No messages yet"}
        </CardDescription>
        <Link
          className="text-sm font-medium underline underline-offset-4"
          href={routes.messages.conversation(thread.id)}
        >
          Open conversation
        </Link>
      </CardHeader>
    </Card>
  )
}
