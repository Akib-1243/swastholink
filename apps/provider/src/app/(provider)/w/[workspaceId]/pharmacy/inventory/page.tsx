import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PharmacyInventoryView } from "@/features/pharmacy"

export const metadata: Metadata = { title: "Inventory" }

export default function PharmacyInventoryPage() {
  return (
    <>
      <PageHeader
        title={"Inventory"}
        description={"Pharmacist stock movements and counts."}
      />
      <PharmacyInventoryView />
    </>
  )
}
