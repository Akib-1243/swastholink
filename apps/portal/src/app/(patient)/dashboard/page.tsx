import Link from "next/link"
import { routes } from "@/config/routes"
import { HealthOverview } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dashboard" }

export default async function DashboardPage() {
  await requireAuth(routes.dashboard)
  return (
    <Container size="xl" padding="none" className="space-y-8">
      <PageHeader
        title="Dashboard"
        description="View your health summary and manage your patient profile."
        actions={
          <Link
            href={routes.settings.profile}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.user aria-hidden="true" />
            Manage profile
          </Link>
        }
      />
      <HealthOverview />
    </Container>
  )
}
