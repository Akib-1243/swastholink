import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthRecordDetails } from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Record details" }

interface Props {
  readonly params: Promise<{ recordId: string }>
}

export default async function HealthRecordDetailPage({ params }: Props) {
  const { recordId } = await params
  await requireAuth(routes.health.record(recordId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Record details"
        description="Date, source, status and correction history for this health record."
      />
      <Suspense
        fallback={
          <div role="status" aria-label="Loading">
            <Skeleton aria-hidden="true" className="h-64 w-full rounded-xl" />
          </div>
        }
      >
        <HealthRecordDetails recordId={recordId} />
      </Suspense>
    </Container>
  )
}
