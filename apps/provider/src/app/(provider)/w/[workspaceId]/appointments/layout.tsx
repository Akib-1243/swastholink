import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function AppointmentsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.appointments

  return (
    <WorkspaceSection
      label="Appointments"
      tabs={[
        { label: "Calendar", href: section.calendar(workspaceId) },
        { label: "Upcoming", href: section.upcoming(workspaceId) },
        { label: "Completed", href: section.completed(workspaceId) },
        { label: "Requests", href: section.requests(workspaceId) },
        { label: "Availability", href: section.availability(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
