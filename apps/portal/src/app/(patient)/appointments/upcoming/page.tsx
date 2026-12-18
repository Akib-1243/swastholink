import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { AppointmentList } from "@/features/appointments"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Upcoming appointments" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function AppointmentsUpcomingPage({ searchParams }: Props) {
  await requireAuth(routes.appointments.upcoming)
  const resolved = await searchParams
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Upcoming appointments"
        description="Your visits that are still ahead, soonest first."
      />
      <Suspense
        key={`upcoming-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <AppointmentList
          page={page}
          upcoming
          basePath={routes.appointments.upcoming}
        />
      </Suspense>
    </Container>
  )
}
