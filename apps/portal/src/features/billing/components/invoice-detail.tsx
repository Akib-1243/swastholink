import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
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
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.wallet className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-1.5">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="text-xl font-semibold break-words">
                  {invoice.invoiceNumber}
                </h2>
              </CardTitle>
              <Badge variant="secondary">
                {invoiceStatusLabel(invoice.status)}
              </Badge>
            </div>
            <CardDescription>
              Issued {invoiceDate(invoice.issuedAt)}
              {invoice.dueAt ? `, due ${invoiceDate(invoice.dueAt)}` : ""}
            </CardDescription>
          </div>
        </CardHeader>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h3 id="items-heading" className="text-lg font-semibold">
              What this bill is for
            </h3>
          </CardTitle>
        </CardHeader>
        <CardContent aria-labelledby="items-heading">
          {invoice.items.length === 0 ? (
            <EmptyState
              icon="wallet"
              title="No items listed"
              description="This invoice has no itemised charges."
            />
          ) : (
            <ul className="divide-y divide-border rounded-xl border border-border">
              {invoice.items.map((item) => (
                <li
                  key={item.id}
                  className="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5 text-sm"
                >
                  <span className="break-words">
                    {item.description}
                    {item.quantity > 1 ? ` × ${item.quantity}` : ""}
                  </span>
                  <span className="font-medium tabular-nums">
                    {formatMoney(item.totalMinor, invoice.currency)}
                  </span>
                </li>
              ))}
            </ul>
          )}
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h3 className="text-lg font-semibold">Summary</h3>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <dl className="space-y-2">
            <div className="flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/30 px-4 py-3">
              <dt>Total</dt>
              <dd className="font-medium tabular-nums">
                {formatMoney(invoice.totalMinor, invoice.currency)}
              </dd>
            </div>
            <div className="flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/30 px-4 py-3">
              <dt>Paid</dt>
              <dd className="font-medium tabular-nums">
                {formatMoney(invoice.amountPaidMinor, invoice.currency)}
              </dd>
            </div>
            <div className="flex items-center justify-between gap-3 rounded-xl border border-primary/30 bg-primary/5 px-4 py-3">
              <dt className="font-medium">Outstanding</dt>
              <dd className="font-semibold tabular-nums">
                {formatMoney(outstanding, invoice.currency)}
              </dd>
            </div>
          </dl>
        </CardContent>
      </Card>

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
        <StatusBanner tone="success" title="This invoice is fully paid." />
      )}
    </div>
  )
}
