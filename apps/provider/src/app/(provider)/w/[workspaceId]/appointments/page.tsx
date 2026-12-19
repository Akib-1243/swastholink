import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Appointments" }

export default async function AppointmentsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <>
      <PageHeader
        title="Appointments"
        description="Navigate scheduling in this workspace."
      />
      <NavList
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
            label: "Completed",
            href: routes.workspaceScoped.appointments.completed(workspaceId),
          },
          {
            label: "Availability",
            href: routes.workspaceScoped.appointments.availability(workspaceId),
          },
          {
            label: "Service bookings",
            href: routes.workspaceScoped.bookings.index(workspaceId),
          },
        ]}
      />
    </>
  )
}
