import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { GovernanceCatalogList } from "@/features/governance"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Organization types" }

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<{ page?: string | string[] }>
}) {
  await requireAdminAccess(routes.governance.organizationTypes)
  const { page } = await searchParams
  const parsed =
    typeof page === "string" && /^\d+$/.test(page) ? Number(page) : 1
  const pageNumber = Number.isSafeInteger(parsed) && parsed > 0 ? parsed : 1

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Organization types" />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <GovernanceCatalogList
          kind="organizationTypes"
          page={pageNumber}
          href={routes.governance.organizationTypes}
        />
      </Suspense>
    </Container>
  )
}
