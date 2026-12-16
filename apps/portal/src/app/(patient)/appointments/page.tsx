import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Appointments" }

export default function AppointmentsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Appointments" description="Manage scheduled care." />
      <SectionLinks
        label="Appointments"
        links={[
          {
            label: "Upcoming appointments",
            href: routes.appointments.upcoming,
          },
          { label: "Past appointments", href: routes.appointments.past },
          { label: "Book an appointment", href: routes.appointments.book },
        ]}
      />
    </Container>
  )
}
