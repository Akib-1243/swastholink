import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { HealthOverview } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health overview" }

export default async function HealthOverviewPage() {
  await requireAuth(routes.health.overview)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health overview"
        description="A summary of the health records available to you."
      />
      <HealthOverview />
    </Container>
  )
}
