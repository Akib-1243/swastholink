import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CareRecordGallery } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Clinical documents" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    type?: string | string[]
  }>
}

export default async function HealthDocumentsPage({ searchParams }: Props) {
  await requireAuth(routes.health.documents)
  const query = await searchParams
  const page = pageFrom(query.page)
  const type =
    typeof query.type === "string" ? query.type.slice(0, 60) : undefined
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Clinical documents"
        description="Letters, discharge summaries and reports filed by your care team."
      />
      <CareRecordGallery
        kind="documents"
        page={page}
        basePath={routes.health.documents}
        typeField="documentType"
        dateField="capturedOn"
        icon="file"
        type={type}
      />
    </Container>
  )
}
