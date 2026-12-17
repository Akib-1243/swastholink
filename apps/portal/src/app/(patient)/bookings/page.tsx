import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { BookingList } from "@/features/healthcare-access"
import { parsePageNumber } from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Bookings" }

export default async function BookingsPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string | string[] }>
}) {
  const session = await requireAuth(routes.bookings.index)
  if (
    !session.identity.participations.some(
      (p) => p.type === "patient" && p.verified
    )
  )
    notFound()
  const page = parsePageNumber((await searchParams).page)
  if (page === null) notFound()

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Bookings"
        description="The services you have asked a provider for."
      />
      <BookingList page={page} />
    </Container>
  )
}
