import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function PracticeLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.practice

  return (
    <WorkspaceSection
      label="Practice"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Profile", href: section.profile(workspaceId) },
        { label: "Schedule", href: section.schedule(workspaceId) },
        { label: "Credentials", href: section.credentials(workspaceId) },
        { label: "Specialties", href: section.specialties(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
