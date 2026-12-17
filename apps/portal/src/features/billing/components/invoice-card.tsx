import type { Invoice } from "@swastholink/contracts"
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
  invoiceStatusLabel,
} from "../utils/billing-display"

export function InvoiceCard({ invoice }: { readonly invoice: Invoice }) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{invoice.invoiceNumber}</h2>
          </CardTitle>
          <Badge variant="secondary">{invoiceStatusLabel(invoice.status)}</Badge>
        </div>
        <CardDescription>
          {formatMoney(invoice.amountDueMinor, invoice.currency)} outstanding of{" "}
          {formatMoney(invoice.totalMinor, invoice.currency)}
        </CardDescription>
        <p className="text-sm text-muted-foreground">
          Issued {invoiceDate(invoice.issuedAt)}
        </p>
        <Link
          className="text-sm font-medium underline underline-offset-4"
          href={routes.billing.invoice(invoice.id)}
        >
          View invoice
        </Link>
      </CardHeader>
    </Card>
  )
}
