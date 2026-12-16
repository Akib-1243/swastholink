import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function IntelligenceLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.intelligence

  return (
    <WorkspaceSection
      label="Intelligence"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Assistant", href: section.assistant(workspaceId) },
        {
          label: "Clinical summary",
          href: section.clinicalSummary(workspaceId),
        },
        { label: "Workflows", href: section.workflows(workspaceId) },
        { label: "Tasks", href: section.tasks(workspaceId) },
        { label: "Knowledge", href: section.knowledge(workspaceId) },
        { label: "History", href: section.history(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
