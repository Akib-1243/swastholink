import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function CareLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.care

  return (
    <WorkspaceSection
      label="Care"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Patients", href: section.patients(workspaceId) },
        { label: "Programs", href: section.programs(workspaceId) },
        { label: "Plans", href: section.plans(workspaceId) },
        { label: "Episodes", href: section.episodes(workspaceId) },
        { label: "Visits", href: section.visits(workspaceId) },
        { label: "Tasks", href: section.tasks(workspaceId) },
        { label: "Monitoring", href: section.monitoring(workspaceId) },
        { label: "Caregivers", href: section.caregivers(workspaceId) },
        { label: "Enrollment", href: section.enrollment(workspaceId) },
        { label: "Escalations", href: section.escalations(workspaceId) },
        {
          label: "Medication Support",
          href: section.medicationSupport(workspaceId),
        },
        { label: "Rehabilitation", href: section.rehabilitation(workspaceId) },
        { label: "Transitions", href: section.transitions(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
