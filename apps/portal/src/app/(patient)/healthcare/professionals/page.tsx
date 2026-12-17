import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { ProfessionalDirectory, parsePage, parseSearchTerm } from "@/features/healthcare"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Find a clinician" }

interface Props {
  readonly searchParams: Promise<{
    q?: string | string[]
    page?: string | string[]
  }>
}

export default async function HealthcareProfessionalsPage({
  searchParams,
}: Props) {
  await requireAuth(routes.healthcare.professionals)
  const resolved = await searchParams
  const q = parseSearchTerm(resolved.q)
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Find a clinician"
        description="Browse the published professionals and the care they offer."
      />
      <Suspense
        key={`${q ?? ""}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <ProfessionalDirectory q={q} page={page} />
      </Suspense>
    </Container>
  )
}
