import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CareRecordList, VitalsTrend } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Vitals" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    measure?: string | string[]
  }>
}

export default async function HealthVitalsPage({ searchParams }: Props) {
  await requireAuth(routes.health.vitals)
  const query = await searchParams
  const page = pageFrom(query.page)
  const measure =
    typeof query.measure === "string" ? query.measure.slice(0, 120) : undefined
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Vitals"
        description="Your latest readings at a glance. Choose one to see how it has changed."
      />
      <VitalsTrend basePath={routes.health.vitals} measure={measure} />
      <CareRecordList
        kind="vitals"
        page={page}
        basePath={routes.health.vitals}
      />
    </Container>
  )
}
