import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import {
  HealthTimelineFilters,
  HealthTimelineList,
  parseDate,
  parsePage,
  parseTimelineKind,
} from "@/features/health-timeline"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health timeline" }

interface Props {
  readonly searchParams: Promise<{
    recordKind?: string | string[]
    page?: string | string[]
    from?: string | string[]
    to?: string | string[]
  }>
}

export default async function HealthTimelinePage({ searchParams }: Props) {
  await requireAuth(routes.health.timeline)
  const resolved = await searchParams
  const recordKind = parseTimelineKind(resolved.recordKind)
  const page = parsePage(resolved.page)
  const from = parseDate(resolved.from)
  const to = parseDate(resolved.to)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health timeline"
        description="Your health records in date order, from every clinician and system you have shared with."
      />
      <HealthTimelineFilters activeKind={recordKind} />
      <Suspense
        key={`${recordKind ?? "all"}-${page}-${from ?? ""}-${to ?? ""}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <HealthTimelineList
          recordKind={recordKind}
          page={page}
          from={from}
          to={to}
        />
      </Suspense>
    </Container>
  )
}
