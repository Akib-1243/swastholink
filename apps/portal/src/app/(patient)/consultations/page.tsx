import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { ConsultationList, parsePageNumber } from "@/features/consultations"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"
export const metadata: Metadata = { title: "Consultations" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function ConsultationsPage({ searchParams }: Props) {
  await requireAuth(routes.consultations.index)
  const page = parsePageNumber((await searchParams).page)
  if (page === null) {
    return (
      <Container size="xl" padding="none" className="space-y-6">
        <PageHeader
          title="Consultations"
          description="Your consultation history."
        />
      </Container>
    )
  }

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Consultations"
        description="Your consultation history."
      />
      <Suspense
        key={page}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <ConsultationList page={page} />
      </Suspense>
    </Container>
  )
}
