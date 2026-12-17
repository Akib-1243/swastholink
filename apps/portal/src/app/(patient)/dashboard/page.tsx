import Link from "next/link"
import { routes } from "@/config/routes"
import { HealthOverview } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dashboard" }

export default async function DashboardPage() {
  await requireAuth(routes.dashboard)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Dashboard"
        description="View your health summary and manage your patient profile."
      />
      <Link className="inline-block underline" href={routes.settings.profile}>
        Manage patient profile
      </Link>
      <HealthOverview />
    </Container>
  )
}
