import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import {
  CatalogDetailsEditor,
  GovernanceCatalogList,
} from "@/features/governance"
import { QueryProvider } from "@/providers/query-provider"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Specialties" }

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<{ page?: string | string[] }>
}) {
  await requireAdminAccess(routes.governance.specialties)
  const { page } = await searchParams
  const parsed =
    typeof page === "string" && /^\d+$/.test(page) ? Number(page) : 1
  const pageNumber = Number.isSafeInteger(parsed) && parsed > 0 ? parsed : 1

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Specialties" />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <GovernanceCatalogList
          kind="specialties"
          page={pageNumber}
          href={routes.governance.specialties}
        />
      </Suspense>
      <QueryProvider>
        <CatalogDetailsEditor kind="specialty" />
      </QueryProvider>
    </Container>
  )
}
