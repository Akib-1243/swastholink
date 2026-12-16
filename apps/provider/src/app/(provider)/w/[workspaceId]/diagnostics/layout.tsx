import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function DiagnosticsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.diagnostics

  return (
    <WorkspaceSection
      label="Diagnostics"
      tabs={[
        { label: "Orders", href: section.orders(workspaceId) },
        { label: "Results", href: section.results(workspaceId) },
        { label: "Reports", href: section.reports(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
