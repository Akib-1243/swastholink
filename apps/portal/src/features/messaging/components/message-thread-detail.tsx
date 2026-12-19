import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Badge } from "@swastholink/ui/components/badge"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getMessageThread } from "../api/get-message-threads"
import { messageTime, threadStatusLabel } from "../utils/messaging-display"
import { MessageReplyForm } from "./message-reply-form"

export async function MessageThreadDetail({ id }: { readonly id: string }) {
  const outcome = await getMessageThread(id)

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This conversation could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.messages.index}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { thread, messages } = outcome.result
  const names = thread.participants
    .map((participant) => participant.name)
    .filter(Boolean)
    .join(", ")

  return (
    <div className="space-y-6">
      <Card className="border-border/70 bg-card/90 shadow-sm">
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-xl font-semibold">
                {thread.subject}
              </h2>
            </CardTitle>
            <Badge variant="secondary">{threadStatusLabel(thread.status)}</Badge>
          </div>
          <CardDescription>
            {names.length > 0
              ? `With ${names}`
              : "No other people on this conversation yet."}
          </CardDescription>
        </CardHeader>
      </Card>

      <section aria-labelledby="messages-heading" className="space-y-3">
        <h3 id="messages-heading" className="text-lg font-semibold">
          Messages
        </h3>
        {messages.length === 0 ? (
          <EmptyState
            icon="message"
            title="No messages yet"
            description="Write the first message in this conversation."
          />
        ) : (
          <ul className="space-y-3">
            {messages.map((message) => (
              <li
                key={message.id}
                className="rounded-xl border border-border/70 bg-card/80 p-4 shadow-sm sm:p-5"
              >
                <p className="whitespace-pre-wrap break-words">{message.body}</p>
                <p className="mt-3 border-t border-border/70 pt-3 text-sm text-muted-foreground">
                  {messageTime(message.sentAt)}
                </p>
              </li>
            ))}
          </ul>
        )}
      </section>

      <section aria-labelledby="reply-heading" className="space-y-3">
        <h3 id="reply-heading" className="text-lg font-semibold">
          Reply
        </h3>
        <MessageReplyForm threadId={thread.id} />
      </section>
    </div>
  )
}
