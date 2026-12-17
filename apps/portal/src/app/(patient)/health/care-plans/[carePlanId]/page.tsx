import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { ClinicalEntryDetail } from "@/features/clinical"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Care plan" }

interface Props {
  readonly params: Promise<{ carePlanId: string }>
}

export default async function HealthCarePlanDetailPage({ params }: Props) {
  await requireAuth(routes.health.carePlans)
  const { carePlanId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Care plan"
        description="The agreed course of treatment, and who to contact."
      />
      <Suspense
        key={carePlanId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <ClinicalEntryDetail kind="care_plan" id={carePlanId} />
      </Suspense>
    </Container>
  )
}
