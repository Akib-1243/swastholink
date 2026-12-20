import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { CatalogGrid } from "@/features/healthcare"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health packages" }

interface Props {
  readonly searchParams: Promise<{
    page?: string | string[]
    q?: string | string[]
  }>
}

export default async function HealthcarePackagesPage({ searchParams }: Props) {
  await requireAuth(routes.healthcare.packages)
  const resolved = await searchParams
  const q =
    typeof resolved.q === "string" && resolved.q.trim().length >= 2
      ? resolved.q.trim().slice(0, 100)
      : undefined
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health packages"
        description="Check-ups and tests bundled together at one price."
      />
      <CatalogGrid
        kind="packages"
        page={pageFrom(resolved.page)}
        q={q}
        basePath={routes.healthcare.packages}
      />
    </Container>
  )
}
