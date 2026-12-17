import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { ClinicalEntryList } from "@/features/clinical"
import { parsePageNumber } from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Procedures" }

export default async function HealthProceduresPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string | string[] }>
}) {
  const session = await requireAuth(routes.health.procedures)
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
        title="Procedures"
        description="Your authorized procedure history."
      />
      <ClinicalEntryList kind="procedure" page={page} />
    </Container>
  )
}
