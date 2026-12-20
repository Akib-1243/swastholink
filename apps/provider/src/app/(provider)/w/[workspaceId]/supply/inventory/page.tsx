import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyInventoryView } from "@/features/supply"

export const metadata: Metadata = { title: "Inventory" }

export default function SupplyInventoryPage() {
  return (
    <>
      <PageHeader
        title={"Inventory"}
        description={"Stock movements and counts."}
      />
      <SupplyInventoryView />
    </>
  )
}
