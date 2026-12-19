import type { Receivable } from "@swastholink/contracts"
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
import {
  formatMoney,
  invoiceDate,
  receivableStatusLabel,
} from "../utils/billing-display"

const InvoiceIcon = icons.wallet

export function ReceivableCard({
  receivable,
}: {
  readonly receivable: Receivable
}) {
  return (
    <Card className="ui-feedback">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <InvoiceIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-base leading-snug font-semibold break-words">
                {receivable.invoiceNumber}
              </h2>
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
            {receivable.dueAt ? ` · Due ${invoiceDate(receivable.dueAt)}` : ""}
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:min-h-8 sm:w-auto"
            )}
            href={routes.billing.invoice(receivable.invoiceId)}
          >
            View invoice
            <icons.arrow aria-hidden="true" />
          </Link>
        </div>
      </CardHeader>
    </Card>
  )
}
