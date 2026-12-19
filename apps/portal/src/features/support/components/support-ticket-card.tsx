import type { SupportTicket } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  supportCategoryLabel,
  supportDate,
  supportStatusLabel,
} from "../utils/support-display"

const HelpIcon = icons.help

export function SupportTicketCard({
  ticket,
}: {
  readonly ticket: SupportTicket
}) {
  return (
    <Card className="ui-feedback">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <HelpIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-base leading-snug font-semibold break-words">
                {ticket.subject}
              </h2>
            </CardTitle>
            <Badge variant="secondary">
              {supportCategoryLabel(ticket.category)}
            </Badge>
            <Badge variant="outline">{supportStatusLabel(ticket.status)}</Badge>
          </div>
          <p className="text-sm text-muted-foreground">
            Raised {supportDate(ticket.createdAt)}
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:min-h-8 sm:w-auto"
            )}
            href={routes.support.detail(ticket.id)}
          >
            View request
            <icons.arrow aria-hidden="true" />
          </Link>
        </div>
      </CardHeader>
    </Card>
  )
}
