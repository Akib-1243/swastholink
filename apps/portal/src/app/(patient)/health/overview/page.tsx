import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthOverviewContent } from "@/features/health-overview"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health overview" }

export default async function Page() {
  await requireAuth(routes.health.overview)
  
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Health overview" description="See a summary of your available health records." />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <HealthOverviewContent />
      </Suspense>
    </Container>
  )
}
