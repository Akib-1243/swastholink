import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function IntegrationsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.integrations

  return (
    <WorkspaceSection
      label="Integrations"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Systems", href: section.systems(workspaceId) },
        { label: "Connections", href: section.connections(workspaceId) },
        { label: "Exchanges", href: section.exchanges(workspaceId) },
        { label: "Mappings", href: section.mappings(workspaceId) },
        { label: "Reconciliation", href: section.reconciliation(workspaceId) },
        {
          label: "Synchronization",
          href: section.synchronization(workspaceId),
        },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
