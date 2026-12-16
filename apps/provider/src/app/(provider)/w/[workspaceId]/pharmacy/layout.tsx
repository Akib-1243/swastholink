import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function PharmacyLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.pharmacy

  return (
    <WorkspaceSection
      label="Pharmacy"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Catalog", href: section.catalog(workspaceId) },
        { label: "Inventory", href: section.inventory(workspaceId) },
        { label: "Dispensing", href: section.dispensing(workspaceId) },
        { label: "Refills", href: section.refills(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
