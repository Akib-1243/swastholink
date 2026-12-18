import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"
import { routes } from "@/config/routes"
import {
  HealthRecordFilters,
  PatientRecordList,
  parsePage,
  parseRecordKind,
} from "@/features/health-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health records" }

interface Props {
  readonly searchParams: Promise<{
    recordKind?: string | string[]
    page?: string | string[]
  }>
}

export default async function HealthRecordsPage({ searchParams }: Props) {
  await requireAuth(routes.health.records)
  const resolved = await searchParams
  const recordKind = parseRecordKind(resolved.recordKind)
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Health records"
        description="Your longitudinal clinical records, newest first."
      />
      <NavList
        label="Record sections"
        links={[
          ...(navigation.main as readonly NavigationItem[]).filter((item) =>
            ["Documents", "Prescriptions", "Lab Reports"].includes(item.title)
          ),
          ...(navigation.account as readonly NavigationItem[]).filter(
            (item) => item.title === "Share"
          ),
        ].map((item) => ({
          label: item.title,
          href: item.href,
          icon: item.icon,
        }))}
      />
      <HealthRecordFilters activeKind={recordKind} />
      <Suspense
        key={`${recordKind ?? "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <PatientRecordList recordKind={recordKind} page={page} />
      </Suspense>
    </Container>
  )
}
