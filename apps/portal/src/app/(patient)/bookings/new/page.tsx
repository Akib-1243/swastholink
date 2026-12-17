import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { NewBooking } from "@/features/healthcare-access"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "New booking" }

export default async function BookingsNewPage() {
  const session = await requireAuth(routes.bookings.new)
  if (
    !session.identity.participations.some(
      (p) => p.type === "patient" && p.verified
    )
  )
    notFound()

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="New booking"
        description="Ask a provider for a service. They will confirm or decline it."
      />
      <NewBooking />
    </Container>
  )
}
