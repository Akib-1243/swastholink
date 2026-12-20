import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { WorkspaceClinicalRecords } from "@/features/clinical-workspace"

export const metadata: Metadata = { title: "Conditions" }

export default async function Page({
  params,
  searchParams,
}: {
  readonly params: Promise<{ workspaceId: string }>
  readonly searchParams: Promise<{ page?: string | string[] }>
}) {
  const { workspaceId } = await params
  const { page } = await searchParams
  const parsed =
    typeof page === "string" && /^\d+$/.test(page) ? Number(page) : 1
  const pageNumber = Number.isSafeInteger(parsed) && parsed > 0 ? parsed : 1
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Conditions" />
      <Suspense fallback={<Skeleton className="h-28 w-full" />}>
        <WorkspaceClinicalRecords
          kind="conditions"
          workspaceId={workspaceId}
          page={pageNumber}
          href={routes.workspaceScoped.clinical.conditions(workspaceId)}
        />
      </Suspense>
    </Container>
  )
}
