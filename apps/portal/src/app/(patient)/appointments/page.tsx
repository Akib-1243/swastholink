import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default function AppointmentsPage() {
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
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
