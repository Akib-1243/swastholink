import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { LabReportDetail } from "@/features/diagnostics"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Lab report" }

interface Props {
  readonly params: Promise<{ reportId: string }>
}

export default async function HealthLabReportDetailPage({ params }: Props) {
  const { reportId } = await params
  const session = await requireAuth(routes.health.labReport(reportId))
  if (
    !session.identity.participations.some(
      (p) => p.type === "patient" && p.verified
    )
  )
    notFound()

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Lab report"
        description="The measured values and conclusion in this report."
      />
      <Suspense
        fallback={
          <div role="status" aria-label="Loading">
            <Skeleton aria-hidden="true" className="h-64 w-full rounded-xl" />
          </div>
        }
      >
        <LabReportDetail reportId={reportId} />
      </Suspense>
    </Container>
  )
}
