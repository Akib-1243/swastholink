import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { MonitoringPlanDetail } from "@/features/health-tracking"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Tracking plan" }

interface Props {
  readonly params: Promise<{ metricId: string }>
}

export default async function HealthTrackingMonitoringDetailPage({
  params,
}: Props) {
  await requireAuth(routes.healthTracking.monitoring)
  const { metricId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Tracking plan"
        description="One thing you are keeping an eye on, with the readings you recorded."
      />
      <Suspense
        key={metricId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <MonitoringPlanDetail id={metricId} />
      </Suspense>
    </Container>
  )
}
