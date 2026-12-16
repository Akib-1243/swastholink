import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { LabReportList, parsePageNumber } from "@/features/diagnostics"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Lab Reports" }

export default async function HealthLabReportsPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string | string[] }>
}) {
  const session = await requireAuth(routes.health.labReports)
  if (
    !session.identity.participations.some(
      (p) => p.type === "patient" && p.verified
    )
  )
    notFound()
  const page = parsePageNumber((await searchParams).page)
  if (page === null) notFound()

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Lab Reports"
        description="Your lab reports, including preliminary and final results."
      />
      <Suspense
        fallback={
          <div role="status" aria-label="Loading">
            <Skeleton aria-hidden="true" className="h-40 w-full rounded-xl" />
          </div>
        }
      >
        <LabReportList page={page} />
      </Suspense>
    </Container>
  )
}
