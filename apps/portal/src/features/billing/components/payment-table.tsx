import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { TrendChart } from "@swastholink/ui/components/trend-chart"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { formatDate, formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { RecordTable } from "@/components/common/record-table"
import { StatusBadge } from "@/components/common/status-badge"
import { routes } from "@/config/routes"
import { getPayments, getReceivables } from "../api/get-billing"
import { formatMoney } from "../utils/billing-display"

const monthLabel = new Intl.DateTimeFormat("en-GB", {
  month: "short",
  timeZone: "Asia/Dhaka",
})
const monthKey = new Intl.DateTimeFormat("en-CA", {
  year: "numeric",
  month: "2-digit",
  timeZone: "Asia/Dhaka",
})

/**
 * What the patient still owes and the way to pay it first, then how much they
 * paid each month, then every payment.
 */
export async function PaymentTable({ page }: { readonly page: number }) {
  const [payments, receivables] = await Promise.all([
    getPayments({ page }),
    getReceivables({ page: 1 }),
  ])
  if (payments.status === "error") return <LoadError what="Your payments" />
  const { data, meta } = payments.result

  const open =
    receivables.status === "ok"
      ? receivables.result.data.filter(
          (row) =>
            row.status === "outstanding" || row.status === "partially_paid"
        )
      : []
  const currency = open[0]?.currency ?? data[0]?.currency ?? "BDT"
  const owed = open
    .filter((row) => row.currency === currency)
    .reduce((sum, row) => sum + row.amountDueMinor, 0)
  const nextDue = open
    .map((row) => row.dueAt)
    .filter((due): due is string => due !== null)
    .sort()[0]

  const now = new Date()
  const months = Array.from({ length: 6 }, (_, index) => {
    const date = new Date(now.getFullYear(), now.getMonth() - (5 - index), 15)
    return {
      key: monthKey.format(date),
      label: monthLabel.format(date),
      value: 0,
    }
  })
  for (const payment of data) {
    if (
      payment.status !== "paid" ||
      !payment.createdAt ||
      payment.currency !== currency
    )
      continue
    const month = months.find(
      (entry) => entry.key === monthKey.format(new Date(payment.createdAt!))
    )
    if (month) month.value += payment.amountMinor / 100
  }

  return (
    <div className="space-y-6">
      <div className="grid gap-4 lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)]">
        <Card>
          <CardHeader>
            <CardDescription>Balance owed</CardDescription>
            <CardTitle className="text-4xl font-semibold tabular-nums">
              {receivables.status === "error"
                ? "—"
                : formatMoney(owed, currency)}
            </CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm text-muted-foreground">
              {receivables.status === "error"
                ? "Your balance could not be loaded."
                : open.length === 0
                  ? "You are all paid up."
                  : `${open.length} unpaid invoice${open.length === 1 ? "" : "s"}${nextDue ? ` · next due ${formatDate(nextDue)}` : ""}`}
            </p>
            {open.length > 0 ? (
              <Link
                href={routes.billing.receivables}
                className={buttonVariants({ size: "lg" })}
              >
                <icons.wallet aria-hidden="true" />
                Pay now
              </Link>
            ) : null}
          </CardContent>
        </Card>
        <Card>
          <CardHeader>
            <CardTitle>Paid each month</CardTitle>
            <CardDescription>
              Completed payments in {currency}, last six months, from this page
              of payments
            </CardDescription>
          </CardHeader>
          <CardContent>
            <TrendChart
              data={months}
              seriesLabel={`Paid (${currency})`}
              kind="bar"
            />
          </CardContent>
        </Card>
      </div>
      <section className="space-y-3">
        <h2 className="text-lg font-semibold">All payments</h2>
        <RecordTable
          label="Payments"
          rows={data}
          href={(row) => routes.payments.detail(row.id)}
          columns={[
            {
              header: "Amount",
              cell: (row) => formatMoney(row.amountMinor, row.currency),
            },
            {
              header: "Status",
              cell: (row) => <StatusBadge status={row.status} />,
            },
            {
              header: "Reference",
              cell: (row) => row.providerReference ?? "—",
            },
            {
              header: "Date",
              cell: (row) => formatDateTime(row.createdAt) ?? "—",
            },
          ]}
          empty={{
            icon: "wallet",
            title: "No payments yet",
            description: "When you pay an invoice, the payment appears here.",
          }}
        />
        <PagePager basePath={routes.payments.index} meta={meta} />
      </section>
    </div>
  )
}
