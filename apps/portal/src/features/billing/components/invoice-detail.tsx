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
import { getInvoice } from "../api/get-billing"
import { formatMoney, invoiceDate, invoiceStatusLabel } from "../utils/billing-display"
import { PayInvoiceForm } from "./pay-invoice-form"

export async function InvoiceDetail({ id }: { readonly id: string }) {
  const outcome = await getInvoice(id)

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This invoice could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.billing.invoices}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const invoice = outcome.result
  const outstanding = invoice.amountDueMinor

  return (
    <div className="space-y-6">
      <div className="space-y-2">
        <div className="flex flex-wrap items-center gap-2">
          <h2 className="break-words text-xl font-semibold">
            {invoice.invoiceNumber}
          </h2>
          <Badge variant="secondary">{invoiceStatusLabel(invoice.status)}</Badge>
        </div>
        <p className="text-sm text-muted-foreground">
          Issued {invoiceDate(invoice.issuedAt)}
          {invoice.dueAt ? `, due ${invoiceDate(invoice.dueAt)}` : ""}
        </p>
      </div>

      <section aria-labelledby="items-heading" className="space-y-3">
        <h3 id="items-heading" className="text-lg font-semibold">
          What this bill is for
        </h3>
        {invoice.items.length === 0 ? (
          <EmptyState
            icon="wallet"
            title="No items listed"
            description="This invoice has no itemised charges."
          />
        ) : (
          <ul className="space-y-2">
            {invoice.items.map((item) => (
              <li
                key={item.id}
                className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border px-4 py-3"
              >
                <span>
                  {item.description}
                  {item.quantity > 1 ? ` × ${item.quantity}` : ""}
                </span>
                <span className="font-medium">
                  {formatMoney(item.totalMinor, invoice.currency)}
                </span>
              </li>
            ))}
          </ul>
        )}
      </section>

      <dl className="space-y-2">
        <div className="flex items-center justify-between gap-2">
          <dt>Total</dt>
          <dd className="font-medium">
            {formatMoney(invoice.totalMinor, invoice.currency)}
          </dd>
        </div>
        <div className="flex items-center justify-between gap-2">
          <dt>Paid</dt>
          <dd className="font-medium">
            {formatMoney(invoice.amountPaidMinor, invoice.currency)}
          </dd>
        </div>
        <div className="flex items-center justify-between gap-2">
          <dt>Outstanding</dt>
          <dd className="font-medium">
            {formatMoney(outstanding, invoice.currency)}
          </dd>
        </div>
      </dl>

      {outstanding > 0 ? (
        <section aria-labelledby="pay-heading" className="space-y-3">
          <h3 id="pay-heading" className="text-lg font-semibold">
            Pay this invoice
          </h3>
          <PayInvoiceForm
            invoiceId={invoice.id}
            amountMinor={outstanding}
            currency={invoice.currency}
          />
        </section>
      ) : (
        <p role="status">This invoice is fully paid.</p>
      )}
    </div>
  )
}
