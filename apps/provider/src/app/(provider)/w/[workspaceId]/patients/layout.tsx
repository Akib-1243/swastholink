import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function PatientsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.patients

  return (
    <WorkspaceSection
      label="Patients"
      tabs={[
        { label: "Directory", href: section.directory(workspaceId) },
        { label: "Search", href: section.search(workspaceId) },
        { label: "Registration", href: section.registration(workspaceId) },
        { label: "Requests", href: section.requests(workspaceId) },
        { label: "Connect", href: section.connect(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
