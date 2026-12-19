import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { appointmentStatuses } from "@swastholink/contracts"
import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { AppointmentList, NextAppointment } from "@/features/appointments"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Appointments" }

interface Props {
  readonly searchParams: Promise<{
    status?: string | string[]
    page?: string | string[]
  }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function AppointmentsPage({ searchParams }: Props) {
  await requireAuth(routes.appointments.index)
  const resolved = await searchParams
  const page = parsePage(resolved.page)
  const rawStatus = Array.isArray(resolved.status)
    ? resolved.status[0]
    : resolved.status
  // Only a known status reaches the API; anything else lists every appointment.
  const status = appointmentStatuses.find((known) => known === rawStatus)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Appointments"
        description="Your next visit first, then every booked and past visit."
        actions={
          <Link href={routes.appointments.book} className={buttonVariants()}>
            <icons.plus aria-hidden="true" />
            Book appointment
          </Link>
        }
      />
      {page === 1 && !status ? <NextAppointment /> : null}
      <Suspense
        key={`${status ?? "all"}-${page}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <AppointmentList page={page} status={status} />
      </Suspense>
    </Container>
  )
}
