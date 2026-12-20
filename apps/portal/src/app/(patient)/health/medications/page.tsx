import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CareRecordList, MedicationToday } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Medications" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function HealthMedicationsPage({ searchParams }: Props) {
  await requireAuth(routes.health.medications)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Medications"
        description="What to take today, and how the last week went."
      />
      <MedicationToday />
      <h2 className="text-lg font-semibold">All doses</h2>
      <CareRecordList
        kind="medications"
        page={page}
        basePath={routes.health.medications}
        detailPath={routes.health.medication}
      />
    </Container>
  )
}
