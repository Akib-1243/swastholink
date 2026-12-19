import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { PaymentDetail } from "@/features/billing"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Payment" }

interface Props {
  readonly params: Promise<{ paymentId: string }>
}

export default async function PaymentDetailPage({ params }: Props) {
  const { paymentId } = await params
  await requireAuth(routes.payments.detail(paymentId))
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Payment"
        actions={
          <Link
            href={routes.payments.index}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            All payments
          </Link>
        }
      />
      <PaymentDetail id={paymentId} />
    </Container>
  )
}
