import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthGraphFilters, HealthGraphList } from "@/features/health-graph"
import { parsePage, parseTimelineKind } from "@/features/health-timeline"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health graph" }

interface Props {
  readonly searchParams: Promise<{
    recordKind?: string | string[]
    page?: string | string[]
  }>
}

export default async function HealthGraphPage({ searchParams }: Props) {
  await requireAuth(routes.health.graph)
  const resolved = await searchParams
  const recordKind = parseTimelineKind(resolved.recordKind)
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health graph"
        description="Your records, and how they connect to each other, to the people who entered them and to where they were recorded."
      />
      <HealthGraphFilters activeKind={recordKind} />
      <Suspense
        key={`${recordKind ?? "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <HealthGraphList recordKind={recordKind} page={page} />
      </Suspense>
    </Container>
  )
}
