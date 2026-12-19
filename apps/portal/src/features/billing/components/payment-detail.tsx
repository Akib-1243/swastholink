import { buttonVariants } from "@swastholink/ui/components/button"
import Link from "next/link"
import { formatDateTime } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { RecordDetails } from "@/components/common/record-details"
import { StatusBadge } from "@/components/common/status-badge"
import { routes } from "@/config/routes"
import { getPayment } from "../api/get-payment"
import { formatMoney } from "../utils/billing-display"

/** One payment and the invoice it paid. */
export async function PaymentDetail({ id }: { readonly id: string }) {
  const outcome = await getPayment(id)
  if (outcome.status === "error") return <LoadError what="This payment" />
  const { payment } = outcome
  return (
    <RecordDetails
      title={formatMoney(payment.amountMinor, payment.currency)}
      fields={[
        { label: "Status", value: <StatusBadge status={payment.status} /> },
        { label: "Paid on", value: formatDateTime(payment.createdAt) },
        { label: "Provider reference", value: payment.providerReference },
      ]}
    >
      <Link
        href={routes.billing.invoice(payment.invoiceId)}
        className={buttonVariants({ variant: "outline" })}
      >
        View invoice
      </Link>
    </RecordDetails>
  )
}
