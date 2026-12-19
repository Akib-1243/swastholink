import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import Link from "next/link"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { PaymentTable } from "@/features/billing"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Payments" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function PaymentsPage({ searchParams }: Props) {
  await requireAuth(routes.payments.index)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Payments"
        description="Every payment you made and the invoice it paid."
        actions={
          <Link
            href={routes.billing.invoices}
            className={buttonVariants({ variant: "outline" })}
          >
            View invoices
          </Link>
        }
      />
      <PaymentTable page={page} />
    </Container>
  )
}
