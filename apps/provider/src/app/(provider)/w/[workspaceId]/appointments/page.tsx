import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default async function AppointmentsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <SectionEntry
      title="Appointments"
      description="Navigate scheduling in this workspace."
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
  )
}
