import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function WorkspaceLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.workspace

  return (
    <WorkspaceSection
      label="Organization"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Profile", href: section.profile(workspaceId) },
        { label: "Locations", href: section.locations(workspaceId) },
        { label: "Members", href: section.members(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
