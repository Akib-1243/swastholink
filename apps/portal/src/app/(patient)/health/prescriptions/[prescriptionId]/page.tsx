import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { PrescriptionDetail } from "@/features/prescriptions"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Prescription" }

interface Props {
  readonly params: Promise<{ prescriptionId: string }>
}

export default async function HealthPrescriptionDetailPage({ params }: Props) {
  const { prescriptionId } = await params
  await requireAuth(routes.health.prescription(prescriptionId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Prescription"
        description="What was prescribed, and who prescribed it."
      />
      <Suspense
        key={prescriptionId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
          </div>
        }
      >
        <PrescriptionDetail prescriptionId={prescriptionId} />
      </Suspense>
    </Container>
  )
}
