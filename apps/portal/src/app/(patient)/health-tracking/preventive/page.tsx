import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { PreventivePlanList } from "@/features/health-tracking"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Preventive" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function HealthTrackingPreventivePage({
  searchParams,
}: Props) {
  await requireAuth(routes.healthTracking.preventive)
  const resolved = await searchParams
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Preventive"
        description="Vaccines and screenings due for you, and the ones already done or declined."
      />
      <Suspense
        key={`preventive-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <PreventivePlanList page={page} />
      </Suspense>
    </Container>
  )
}
