import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyReceivingView } from "@/features/supply"

export const metadata: Metadata = { title: "Receiving" }

export default function SupplyReceivingPage() {
  return (
    <>
      <PageHeader
        title={"Receiving"}
        description={"Goods received against orders."}
      />
      <SupplyReceivingView />
    </>
  )
}
