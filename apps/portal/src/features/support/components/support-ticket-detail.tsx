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
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.help className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-1.5">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="text-xl font-semibold break-words">
                  {ticket.subject}
                </h2>
              </CardTitle>
              <Badge variant="secondary">
                {supportCategoryLabel(ticket.category)}
              </Badge>
              <Badge variant="outline">
                {supportStatusLabel(ticket.status)}
              </Badge>
            </div>
            <CardDescription>
              Raised {supportDate(ticket.createdAt)}
            </CardDescription>
          </div>
        </CardHeader>
      </Card>

      <section aria-labelledby="support-messages-heading" className="space-y-3">
        <h3
          id="support-messages-heading"
          className="text-lg font-semibold tracking-tight"
        >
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
                className="rounded-2xl bg-card p-4 shadow-sm shadow-foreground/5 sm:p-5"
              >
                <p className="break-words whitespace-pre-wrap">
                  {message.body}
                </p>
                <p className="mt-3 border-t border-border pt-3 text-sm text-muted-foreground">
                  {supportDate(message.sentAt)}
                </p>
              </li>
            ))}
          </ul>
        )}
      </section>

      <section aria-labelledby="support-reply-heading" className="space-y-3">
        <h3
          id="support-reply-heading"
          className="text-lg font-semibold tracking-tight"
        >
          Add a message
        </h3>
        <SupportReplyForm ticketId={ticket.id} />
      </section>
    </div>
  )
}
