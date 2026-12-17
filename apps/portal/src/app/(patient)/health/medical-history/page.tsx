import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { MedicalHistoryList } from "@/features/medical-history"
import { parsePage, parseRecordKind } from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Medical history" }

interface Props {
  readonly searchParams: Promise<{
    recordKind?: string | string[]
    page?: string | string[]
  }>
}

export default async function HealthMedicalHistoryPage({ searchParams }: Props) {
  await requireAuth(routes.health.medicalHistory)
  const resolved = await searchParams
  const recordKind = parseRecordKind(resolved.recordKind)
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Medical history"
        description="Your clinical entries over the years, grouped by the year they happened."
      />
      <Suspense
        key={`${recordKind ?? "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <MedicalHistoryList recordKind={recordKind} page={page} />
      </Suspense>
    </Container>
  )
}
