import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Badge } from "@swastholink/ui/components/badge"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getSupportTicket } from "../api/get-support-tickets"
import {
  supportCategoryLabel,
  supportDate,
  supportStatusLabel,
} from "../utils/support-display"
import { SupportReplyForm } from "./support-reply-form"

export async function SupportTicketDetail({ id }: { readonly id: string }) {
  const outcome = await getSupportTicket(id)

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This support request could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.support.index}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { ticket, messages } = outcome.result

  return (
    <div className="space-y-6">
      <div className="space-y-2">
        <div className="flex flex-wrap items-center gap-2">
          <h2 className="break-words text-xl font-semibold">{ticket.subject}</h2>
          <Badge variant="secondary">
            {supportCategoryLabel(ticket.category)}
          </Badge>
          <Badge variant="outline">{supportStatusLabel(ticket.status)}</Badge>
        </div>
        <p className="text-sm text-muted-foreground">
          Raised {supportDate(ticket.createdAt)}
        </p>
        <p className="whitespace-pre-wrap break-words">{ticket.body}</p>
      </div>

      <section aria-labelledby="support-messages-heading" className="space-y-3">
        <h3 id="support-messages-heading" className="text-lg font-semibold">
          Messages
        </h3>
        {messages.length === 0 ? (
          <EmptyState
            icon="help"
            title="No messages yet"
            description="We will reply here, and you can add more information."
          />
        ) : (
          <ul className="space-y-3">
            {messages.map((message) => (
              <li
                key={message.id}
                className="rounded-xl border border-border p-4"
              >
                <p className="whitespace-pre-wrap break-words">{message.body}</p>
                <p className="mt-2 text-sm text-muted-foreground">
                  {supportDate(message.sentAt)}
                </p>
              </li>
            ))}
          </ul>
        )}
      </section>

      <section aria-labelledby="support-reply-heading" className="space-y-3">
        <h3 id="support-reply-heading" className="text-lg font-semibold">
          Add a message
        </h3>
        <SupportReplyForm ticketId={ticket.id} />
      </section>
    </div>
  )
}
