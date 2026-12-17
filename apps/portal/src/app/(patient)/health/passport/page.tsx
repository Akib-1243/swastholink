import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { HealthPassportContent } from "@/features/health-passport"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health passport" }

export default async function Page() {
  await requireAuth(routes.health.passport)
  
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Health passport" description="View or generate a snapshot of your health records." />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <HealthPassportContent />
      </Suspense>
    </Container>
  )
}
