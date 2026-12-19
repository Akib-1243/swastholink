import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { AppointmentDetail } from "@/features/appointments"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Appointment" }

const UUID = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i

interface Props {
  readonly params: Promise<{ appointmentId: string }>
  readonly searchParams: Promise<{ day?: string | string[] }>
}

function parseDay(raw: string | string[] | undefined): string | undefined {
  const value = Array.isArray(raw) ? raw[0] : raw
  return value && /^\d{4}-\d{2}-\d{2}$/.test(value) ? value : undefined
}

export default async function AppointmentDetailPage({
  params,
  searchParams,
}: Props) {
  const { appointmentId } = await params
  if (!UUID.test(appointmentId)) {
    notFound()
  }
  await requireAuth(routes.appointments.detail(appointmentId))
  const day = parseDay((await searchParams).day)

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Appointment"
        description="See your visit, change the details, move it or cancel it."
      />
      <Suspense
        key={`${appointmentId}-${day ?? "same"}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-40 w-full rounded-xl" />
          </div>
        }
      >
        <AppointmentDetail appointmentId={appointmentId} day={day} />
      </Suspense>
    </Container>
  )
}
