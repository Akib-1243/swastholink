import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default async function AppointmentsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
      <PageHeader
        title="Appointments"
        description="Navigate scheduling in this workspace."
      />
      <SectionLinks
        label="Appointments"
        links={[
          {
            label: "Calendar",
            href: routes.workspaceScoped.appointments.calendar(workspaceId),
          },
          {
            label: "Upcoming appointments",
            href: routes.workspaceScoped.appointments.upcoming(workspaceId),
          },
          {
            label: "Requests",
            href: routes.workspaceScoped.appointments.requests(workspaceId),
          },
          {
            label: "Availability",
            href: routes.workspaceScoped.appointments.availability(workspaceId),
          },
        ]}
      />
    </Container>
  )
}
