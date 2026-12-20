import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyHubView } from "@/features/supply"

export const metadata: Metadata = { title: "Supply" }

export default function SupplyPage() {
  return (
    <>
      <PageHeader
        title={"Supply"}
        description={"Stock, suppliers, orders and recalls."}
      />
      <SupplyHubView />
    </>
  )
}
