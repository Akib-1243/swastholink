import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function FinanceLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.finance

  return (
    <WorkspaceSection
      label="Finance"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Payments", href: section.payments(workspaceId) },
        { label: "Receivables", href: section.receivables(workspaceId) },
        { label: "Payables", href: section.payables(workspaceId) },
        { label: "Claims", href: section.claims(workspaceId) },
        { label: "Coverage", href: section.coverage(workspaceId) },
        { label: "Settlements", href: section.settlements(workspaceId) },
        { label: "Refunds", href: section.refunds(workspaceId) },
        { label: "Ledgers", href: section.ledgers(workspaceId) },
        { label: "Accounting", href: section.accounting(workspaceId) },
        { label: "Reconciliation", href: section.reconciliation(workspaceId) },
        { label: "Compensation", href: section.compensation(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
