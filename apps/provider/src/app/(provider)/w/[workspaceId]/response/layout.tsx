import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function ResponseLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.response

  return (
    <WorkspaceSection
      label="Response"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Requests", href: section.requests(workspaceId) },
        { label: "Dispatch", href: section.dispatch(workspaceId) },
        {
          label: "Active Responses",
          href: section.activeResponses(workspaceId),
        },
        { label: "Incidents", href: section.incidents(workspaceId) },
        { label: "Fleet", href: section.fleet(workspaceId) },
        { label: "Responders", href: section.responders(workspaceId) },
        { label: "Assignments", href: section.assignments(workspaceId) },
        { label: "Coverage", href: section.coverage(workspaceId) },
        { label: "Readiness", href: section.readiness(workspaceId) },
        { label: "Prehospital", href: section.prehospital(workspaceId) },
        { label: "Transportation", href: section.transportation(workspaceId) },
        {
          label: "Medical Transfers",
          href: section.medicalTransfers(workspaceId),
        },
        { label: "Handovers", href: section.handovers(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
