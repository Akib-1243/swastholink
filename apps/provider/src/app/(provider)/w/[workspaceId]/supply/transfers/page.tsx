import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyTransfersView } from "@/features/supply"

export const metadata: Metadata = { title: "Transfers" }

export default function SupplyTransfersPage() {
  return (
    <>
      <PageHeader
        title={"Transfers"}
        description={"Stock moved between stores."}
      />
      <SupplyTransfersView />
    </>
  )
}
