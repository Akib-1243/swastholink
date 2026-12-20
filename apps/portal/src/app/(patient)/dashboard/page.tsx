import Link from "next/link"
import { routes } from "@/config/routes"
import { MedicationToday } from "@/features/care-records"
import { PatientDashboard } from "@/features/dashboard"
import { HealthOverview } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dashboard" }

function greeting(now = new Date()) {
  const hour = Number(
    new Intl.DateTimeFormat("en-GB", {
      hour: "numeric",
      hour12: false,
      timeZone: "Asia/Dhaka",
    }).format(now)
  )
  return hour < 12
    ? "Good morning"
    : hour < 17
      ? "Good afternoon"
      : "Good evening"
}

export default async function DashboardPage() {
  const session = await requireAuth(routes.dashboard)
  const firstName = session.identity.displayName.split(/\s+/)[0]
  return (
    <Container size="xl" padding="none" className="space-y-8">
      <PageHeader
        title={firstName ? `${greeting()}, ${firstName}` : greeting()}
        description={new Intl.DateTimeFormat("en-GB", {
          weekday: "long",
          day: "numeric",
          month: "long",
          timeZone: "Asia/Dhaka",
        }).format(new Date())}
        actions={
          <Link href={routes.appointments.book} className={buttonVariants()}>
            <icons.plus aria-hidden="true" />
            Book appointment
          </Link>
        }
      />
      <PatientDashboard />
      <section aria-labelledby="todays-medicines" className="space-y-4">
        <div className="flex flex-wrap items-end justify-between gap-3">
          <div className="space-y-1">
            <h2
              id="todays-medicines"
              className="text-lg font-semibold tracking-tight"
            >
              Today's medicines
            </h2>
            <p className="text-sm text-muted-foreground">
              Doses scheduled for today, in the order they come.
            </p>
          </div>
          <Link
            href={routes.health.medications}
            className={buttonVariants({ variant: "ghost", size: "sm" })}
          >
            All medicines
            <icons.arrow aria-hidden="true" />
          </Link>
        </div>
        <MedicationToday />
      </section>
      <section aria-labelledby="health-summary" className="space-y-4">
        <div className="space-y-1">
          <h2
            id="health-summary"
            className="text-lg font-semibold tracking-tight"
          >
            Health summary
          </h2>
          <p className="text-sm text-muted-foreground">
            Records your care team has shared with you.
          </p>
        </div>
        <HealthOverview />
      </section>
    </Container>
  )
}
