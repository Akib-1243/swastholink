import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthTimelineList } from "@/features/health-timeline"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health timeline" }

export default async function Page({ searchParams }: { readonly searchParams: Promise<{ page?: string | string[] }> }) {
  await requireAuth(routes.health.timeline)
  const query = await searchParams
  const input = typeof query.page === "string" && /^\d+$/.test(query.page) ? Number(query.page) : 1
  const page = Number.isSafeInteger(input) && input > 0 ? input : 1
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Health timeline" description="Review your recorded health events in date order." />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <HealthTimelineList page={page} />
      </Suspense>
    </Container>
  )
}
