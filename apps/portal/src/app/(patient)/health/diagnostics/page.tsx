import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CareRecordList } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Diagnostic tests" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function HealthDiagnosticsPage({ searchParams }: Props) {
  await requireAuth(routes.health.diagnostics)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Diagnostic tests"
        description="Tests your doctors ordered and where each one stands."
      />
      <CareRecordList
        kind="laboratory"
        page={page}
        basePath={routes.health.diagnostics}
        detailPath={routes.health.diagnostic}
      />
    </Container>
  )
}
