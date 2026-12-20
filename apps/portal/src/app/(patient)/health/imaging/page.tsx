import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CareRecordGallery } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Imaging" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    type?: string | string[]
  }>
}

export default async function HealthImagingPage({ searchParams }: Props) {
  await requireAuth(routes.health.imaging)
  const query = await searchParams
  const page = pageFrom(query.page)
  const type =
    typeof query.type === "string" ? query.type.slice(0, 60) : undefined
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Imaging"
        description="X-rays, ultrasounds and scans, and whether the report is ready."
      />
      <CareRecordGallery
        kind="imaging"
        page={page}
        basePath={routes.health.imaging}
        typeField="modality"
        dateField="performedAt"
        icon="scan"
        type={type}
      />
    </Container>
  )
}
