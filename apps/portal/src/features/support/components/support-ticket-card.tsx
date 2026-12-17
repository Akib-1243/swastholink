import type { SupportTicket } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  supportCategoryLabel,
  supportDate,
  supportStatusLabel,
} from "../utils/support-display"

export function SupportTicketCard({
  ticket,
}: {
  readonly ticket: SupportTicket
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{ticket.subject}</h2>
          </CardTitle>
          <Badge variant="secondary">
            {supportCategoryLabel(ticket.category)}
          </Badge>
          <Badge variant="outline">{supportStatusLabel(ticket.status)}</Badge>
        </div>
        <CardDescription className="break-words">{ticket.body}</CardDescription>
        <p className="text-sm text-muted-foreground">
          Raised {supportDate(ticket.createdAt)}
        </p>
        <Link
          className="text-sm font-medium underline underline-offset-4"
          href={routes.support.detail(ticket.id)}
        >
          View request
        </Link>
      </CardHeader>
    </Card>
  )
}
