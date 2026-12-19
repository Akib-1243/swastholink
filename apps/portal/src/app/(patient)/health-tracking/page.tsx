import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health Tracking" }

export default async function HealthTrackingPage() {
  await requireAuth(routes.healthTracking.index)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health Tracking"
        description="Keep track of the values you monitor, and the plans you follow."
      />
      <NavList
        label="Health tracking"
        links={[
          {
            label: "Tracking plans and readings",
            href: routes.healthTracking.monitoring,
            icon: "activity",
            description:
              "Review the monitoring plans and values you have recorded.",
          },
          {
            label: "Preventive health",
            href: routes.healthTracking.preventive,
            icon: "calendar",
            description:
              "See vaccines and screenings your care team has recorded.",
          },
        ]}
      />
    </Container>
  )
}
