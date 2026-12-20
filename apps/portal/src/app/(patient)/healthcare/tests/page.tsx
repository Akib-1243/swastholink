import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CatalogGrid } from "@/features/healthcare"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Tests" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    q?: string | string[]
  }>
}

export default async function HealthcareTestsPage({ searchParams }: Props) {
  await requireAuth(routes.healthcare.tests)
  const resolved = await searchParams
  const q =
    typeof resolved.q === "string" && resolved.q.trim().length >= 2
      ? resolved.q.trim().slice(0, 100)
      : undefined
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Tests"
        description="Lab tests, the sample they need and who performs them."
      />
      <CatalogGrid
        kind="tests"
        page={pageFrom(resolved.page)}
        q={q}
        basePath={routes.healthcare.tests}
      />
    </Container>
  )
}
