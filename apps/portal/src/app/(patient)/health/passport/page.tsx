import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthPassportView } from "@/features/health-passport"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health passport" }

export default async function HealthPassportPage() {
  await requireAuth(routes.health.passport)
  const patientId = await getOwnPatientId()

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health passport"
        description="A summary of your records that you choose to make and can share with a clinician."
      />
      <Suspense
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <HealthPassportView patientId={patientId} />
      </Suspense>
    </Container>
  )
}
