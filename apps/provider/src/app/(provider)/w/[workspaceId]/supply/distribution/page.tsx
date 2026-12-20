import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyDistributionView } from "@/features/supply"

export const metadata: Metadata = { title: "Distribution" }

export default function SupplyDistributionPage() {
  return (
    <>
      <PageHeader
        title={"Distribution"}
        description={"Distribution orders to locations."}
      />
      <SupplyDistributionView />
    </>
  )
}
