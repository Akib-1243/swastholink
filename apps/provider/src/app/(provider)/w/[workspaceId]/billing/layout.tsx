import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function BillingLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.billing

  return (
    <WorkspaceSection
      label="Billing"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Invoices", href: section.invoices(workspaceId) },
        { label: "Charges", href: section.charges(workspaceId) },
        { label: "Estimates", href: section.estimates(workspaceId) },
        { label: "Pricing", href: section.pricing(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
