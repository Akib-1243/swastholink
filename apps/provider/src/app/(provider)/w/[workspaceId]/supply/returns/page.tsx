import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyReturnsView } from "@/features/supply"

export const metadata: Metadata = { title: "Returns" }

export default function SupplyReturnsPage() {
  return (
    <>
      <PageHeader
        title={"Returns"}
        description={"Stock returned to suppliers."}
      />
      <SupplyReturnsView />
    </>
  )
}
