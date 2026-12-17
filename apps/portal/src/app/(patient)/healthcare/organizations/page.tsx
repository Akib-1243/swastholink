import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { OrganizationDirectory, parseSearchTerm } from "@/features/healthcare"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Organizations" }

interface Props {
  readonly searchParams: Promise<{ q?: string | string[] }>
}

export default async function HealthcareOrganizationsPage({
  searchParams,
}: Props) {
  await requireAuth(routes.healthcare.organizations)
  const resolved = await searchParams
  const q = parseSearchTerm(resolved.q)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations"
        description="Hospitals, clinics, diagnostic centres and pharmacies."
      />
      <Suspense
        key={q ?? ""}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <OrganizationDirectory q={q} />
      </Suspense>
    </Container>
  )
}
