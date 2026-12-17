import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { OrderDetail } from "@/features/healthcare-access"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Order" }

interface Props {
  readonly params: Promise<{ orderId: string }>
}

export default async function OrdersDetailPage({ params }: Props) {
  await requireAuth(routes.orders.index)
  const { orderId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Order"
        description="What you ordered, and what it costs."
      />
      <Suspense
        key={orderId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <OrderDetail id={orderId} />
      </Suspense>
    </Container>
  )
}
