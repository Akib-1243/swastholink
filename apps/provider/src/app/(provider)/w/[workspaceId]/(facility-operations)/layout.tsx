import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function FacilityOperationsLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped

  return (
    <WorkspaceSection
      label="Facility operations"
      tabs={[
        { label: "Admissions", href: section.admissions.index(workspaceId) },
        { label: "Outpatient", href: section.outpatient(workspaceId) },
        { label: "Inpatient", href: section.inpatient(workspaceId) },
        { label: "Wards", href: section.wards(workspaceId) },
        { label: "Beds", href: section.beds(workspaceId) },
        { label: "Emergency", href: section.emergency(workspaceId) },
        { label: "Critical Care", href: section.criticalCare(workspaceId) },
        { label: "Theatre", href: section.theatre(workspaceId) },
        { label: "Nursing", href: section.nursing(workspaceId) },
        { label: "Queues", href: section.queues(workspaceId) },
        { label: "Transfers", href: section.transfers(workspaceId) },
        { label: "Discharge", href: section.discharge(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
