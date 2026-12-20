import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Pagination,
  PaginationContent,
  PaginationItem,
} from "@swastholink/ui/components/pagination"
import { Badge } from "@swastholink/ui/components/badge"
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
import { getPayments } from "../api/get-billing"
import {
  formatMoney,
  invoiceDate,
  paymentStatusLabel,
} from "../utils/billing-display"

const CreditCardIcon = icons["credit-card"]

export async function PaymentList({ page }: { readonly page: number }) {
  const outcome = await getPayments({ page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your payments could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.billing.index}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data, meta } = outcome.result

  if (data.length === 0) {
    if (page > 1) {
      return (
        <EmptyState
          icon="credit-card"
          title="Nothing on this page"
          description="There are no payments at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={routes.billing.index}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="credit-card"
        title="No payments yet"
        description="Payments you make against an invoice appear here."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {data.map((payment) => (
          <li key={payment.id}>
            <Link
              href={routes.payments.detail(payment.id)}
              className="block rounded-2xl outline-none focus-visible:outline-2 focus-visible:outline-ring"
            >
              <Card className="ui-feedback">
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <CreditCardIcon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-1.5">
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h2 className="text-base font-semibold tabular-nums">
                          {formatMoney(payment.amountMinor, payment.currency)}
                        </h2>
                      </CardTitle>
                      <Badge variant="secondary">
                        {paymentStatusLabel(payment.status)}
                      </Badge>
                    </div>
                    <CardDescription>
                      {invoiceDate(payment.createdAt)}
                    </CardDescription>
                  </div>
                </CardHeader>
              </Card>
            </Link>
          </li>
        ))}
      </ul>

      {totalPages > 1 ? (
        <Pagination className="py-2">
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={`${routes.billing.index}?page=${meta.page - 1}`}
                  aria-label="Go to previous page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <PreviousIcon aria-hidden="true" />
                  <span>Previous</span>
                </Link>
              </PaginationItem>
            ) : null}

            <PaginationItem>
              <span className="px-3 text-sm text-muted-foreground tabular-nums">
                Page {meta.page} of {totalPages}
              </span>
            </PaginationItem>

            {meta.page < totalPages ? (
              <PaginationItem>
                <Link
                  href={`${routes.billing.index}?page=${meta.page + 1}`}
                  aria-label="Go to next page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <span>Next</span>
                  <NextIcon aria-hidden="true" />
                </Link>
              </PaginationItem>
            ) : null}
          </PaginationContent>
        </Pagination>
      ) : null}
    </div>
  )
}
