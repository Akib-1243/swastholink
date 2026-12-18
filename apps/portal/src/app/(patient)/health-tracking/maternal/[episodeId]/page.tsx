import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { MaternalEpisodeDetail } from "@/features/health-tracking"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Maternal detail" }

interface Props {
  readonly params: Promise<{ episodeId: string }>
}

export default async function HealthTrackingMaternalDetailPage({
  params,
}: Props) {
  await requireAuth(routes.healthTracking.maternal)
  const { episodeId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Maternal detail"
        description="One pregnancy recorded for you, with its dates and outcome."
      />
      <Suspense
        key={episodeId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <MaternalEpisodeDetail episodeId={episodeId} />
      </Suspense>
    </Container>
  )
}
