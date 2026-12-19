import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { AvailableSlotList } from "@/features/appointments"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Book an appointment" }

interface Props {
  readonly searchParams: Promise<{
    day?: string | string[]
    professionalId?: string | string[]
  }>
}

function parseDay(raw: string | string[] | undefined): string | undefined {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    return undefined
  }
  const parsed = new Date(`${value}T00:00:00Z`)
  return Number.isNaN(parsed.getTime()) ? undefined : value
}

const UUID = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i

function parseProfessionalId(
  raw: string | string[] | undefined
): string | null {
  const value = Array.isArray(raw) ? raw[0] : raw
  return value && UUID.test(value) ? value : null
}

export default async function BookAppointmentPage({ searchParams }: Props) {
  const resolved = await searchParams
  const day = parseDay(resolved.day)
  const professionalId = parseProfessionalId(resolved.professionalId)
  // Come back to the same doctor and day after signing in, not to an empty page.
  const query = new URLSearchParams()
  if (professionalId !== null) {
    query.set("professionalId", professionalId)
  }
  if (day !== undefined) {
    query.set("day", day)
  }
  await requireAuth(
    query.size > 0
      ? `${routes.appointments.book}?${query.toString()}`
      : routes.appointments.book
  )
  const patientId = await getOwnPatientId()

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Book an appointment"
        description="Choose a free time. Some doctors confirm at once; others accept each booking first."
      />
      <Suspense
        key={`${professionalId ?? "none"}-${day ?? "any"}`}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <AvailableSlotList
          patientId={patientId}
          professionalId={professionalId}
          day={day}
        />
      </Suspense>
    </Container>
  )
}
