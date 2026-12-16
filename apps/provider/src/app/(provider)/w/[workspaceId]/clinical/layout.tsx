import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function ClinicalLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.clinical

  return (
    <WorkspaceSection
      label="Clinical"
      tabs={[
        { label: "Encounters", href: section.encounters(workspaceId) },
        { label: "Notes", href: section.notes(workspaceId) },
        { label: "Observations", href: section.observations(workspaceId) },
        { label: "Diagnoses", href: section.diagnoses(workspaceId) },
        { label: "Conditions", href: section.conditions(workspaceId) },
        { label: "Allergies", href: section.allergies(workspaceId) },
        { label: "Procedures", href: section.procedures(workspaceId) },
        { label: "Care Plans", href: section.carePlans(workspaceId) },
        { label: "Referrals", href: section.referrals(workspaceId) },
        { label: "Collaboration", href: section.collaboration(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
