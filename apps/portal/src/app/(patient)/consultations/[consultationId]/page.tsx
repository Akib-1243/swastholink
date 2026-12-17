import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { ConsultationDetail } from "@/features/consultations"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Consultation" }

interface Props {
  readonly params: Promise<{ consultationId: string }>
}

export default async function ConsultationDetailPage({ params }: Props) {
  const { consultationId } = await params
  await requireAuth(routes.consultations.detail(consultationId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Consultation"
        description="What happened during this visit."
      />
      <Suspense
        key={consultationId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
          </div>
        }
      >
        <ConsultationDetail consultationId={consultationId} />
      </Suspense>
    </Container>
  )
}
