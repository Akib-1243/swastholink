import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { PatientVisitDetails } from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Visit details" }

interface Props {
  readonly params: Promise<{ encounterId: string }>
}

export default async function HealthVisitPage({ params }: Props) {
  const { encounterId } = await params
  await requireAuth(routes.health.visit(encounterId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Visit details"
        description="Visit status and notes shared with your own health record."
      />
      <Suspense
        key={encounterId}
        fallback={
          <div role="status" aria-label="Loading">
            <Skeleton aria-hidden="true" className="h-64 w-full rounded-xl" />
          </div>
        }
      >
        <PatientVisitDetails encounterId={encounterId} />
      </Suspense>
    </Container>
  )
}
