import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { InvoiceDetail } from "@/features/billing"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Invoice" }

interface Props {
  readonly params: Promise<{ invoiceId: string }>
}

export default async function BillingInvoicesDetailPage({ params }: Props) {
  await requireAuth(routes.billing.invoices)
  const { invoiceId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Invoice"
        description="What this bill is for, and what is still owed."
      />
      <Suspense
        key={invoiceId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <InvoiceDetail id={invoiceId} />
      </Suspense>
    </Container>
  )
}
