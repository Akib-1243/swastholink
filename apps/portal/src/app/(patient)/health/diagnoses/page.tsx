import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import {
  HealthRecordList,
  parsePageNumber,
} from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Diagnoses" }

export default async function HealthDiagnosesPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string | string[] }>
}) {
  const session = await requireAuth(routes.health.diagnoses)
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
        title="Diagnoses"
        description="Your authorized diagnosis history."
      />
      <HealthRecordList kind="diagnosis" page={page} />
    </Container>
  )
}
