import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { BookingDetail } from "@/features/healthcare-access"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Booking" }

interface Props {
  readonly params: Promise<{ bookingId: string }>
}

export default async function BookingsDetailPage({ params }: Props) {
  await requireAuth(routes.bookings.index)
  const { bookingId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Booking"
        description="What you asked for, and where it stands."
      />
      <Suspense
        key={bookingId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <BookingDetail id={bookingId} />
      </Suspense>
    </Container>
  )
}
