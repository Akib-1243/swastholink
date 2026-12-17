import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import {
  MeasurementList,
  MonitoringPlanList,
} from "@/features/health-tracking"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health tracking" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    metric?: string | string[]
  }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function HealthTrackingMonitoringPage({
  searchParams,
}: Props) {
  await requireAuth(routes.healthTracking.monitoring)
  const resolved = await searchParams
  const page = parsePage(resolved.page)
  const metric = Array.isArray(resolved.metric) ? resolved.metric[0] : resolved.metric

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health tracking"
        description="What you are keeping an eye on, and the readings you have recorded."
      />

      <section aria-labelledby="plans-heading" className="space-y-3">
        <h2 id="plans-heading" className="text-lg font-semibold">
          Tracking plans
        </h2>
        <Suspense
          key={`plans-${page}-${metric ?? "all"}`}
          fallback={
            <div role="status" aria-label="Loading" className="space-y-3">
              <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
              <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            </div>
          }
        >
          <MonitoringPlanList page={page} metricType={metric} />
        </Suspense>
      </section>

      <section aria-labelledby="readings-heading" className="space-y-3">
        <h2 id="readings-heading" className="text-lg font-semibold">
          Readings
        </h2>
        <Suspense
          key={`readings-${page}-${metric ?? "all"}`}
          fallback={
            <div role="status" aria-label="Loading" className="space-y-3">
              <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
              <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
            </div>
          }
        >
          <MeasurementList page={page} metricType={metric} />
        </Suspense>
      </section>
    </Container>
  )
}
