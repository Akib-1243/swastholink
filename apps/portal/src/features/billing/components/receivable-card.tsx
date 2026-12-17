import type { Receivable } from "@swastholink/contracts"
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
  formatMoney,
  invoiceDate,
  receivableStatusLabel,
} from "../utils/billing-display"

export function ReceivableCard({
  receivable,
}: {
  readonly receivable: Receivable
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{receivable.invoiceNumber}</h2>
          </CardTitle>
          <Badge variant="secondary">
            {receivableStatusLabel(receivable.status)}
          </Badge>
        </div>
        <CardDescription>
          {formatMoney(receivable.amountDueMinor, receivable.currency)} owed of{" "}
          {formatMoney(receivable.totalMinor, receivable.currency)}
        </CardDescription>
        <p className="text-sm text-muted-foreground">
          Issued {invoiceDate(receivable.issuedAt)}
          {receivable.dueAt
            ? ` · Due ${invoiceDate(receivable.dueAt)}`
            : ""}
        </p>
        <Link
          className="text-sm font-medium underline underline-offset-4"
          href={routes.billing.invoice(receivable.invoiceId)}
        >
          View invoice
        </Link>
      </CardHeader>
    </Card>
  )
}
