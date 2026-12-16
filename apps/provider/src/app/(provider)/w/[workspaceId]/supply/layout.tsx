import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { routes } from "@/config/routes"

export default async function SupplyLayout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const section = routes.workspaceScoped.supply

  return (
    <WorkspaceSection
      label="Supply"
      tabs={[
        { label: "Overview", href: section.index(workspaceId), match: "exact" },
        { label: "Catalog", href: section.catalog(workspaceId) },
        { label: "Inventory", href: section.inventory(workspaceId) },
        { label: "Batches", href: section.batches(workspaceId) },
        { label: "Warehouses", href: section.warehouses(workspaceId) },
        { label: "Requisitions", href: section.requisitions(workspaceId) },
        { label: "Procurement", href: section.procurement(workspaceId) },
        {
          label: "Purchase Orders",
          href: section.purchaseOrders(workspaceId),
        },
        { label: "Receiving", href: section.receiving(workspaceId) },
        { label: "Distribution", href: section.distribution(workspaceId) },
        { label: "Transfers", href: section.transfers(workspaceId) },
        { label: "Returns", href: section.returns(workspaceId) },
        { label: "Recalls", href: section.recalls(workspaceId) },
        { label: "Suppliers", href: section.suppliers(workspaceId) },
      ]}
    >
      {children}
    </WorkspaceSection>
  )
}
