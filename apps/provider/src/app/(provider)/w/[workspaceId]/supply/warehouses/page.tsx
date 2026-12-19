import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyWarehousesView } from "@/features/supply"

export const metadata: Metadata = { title: "Warehouses" }

export default function SupplyWarehousesPage() {
  return (
    <>
      <PageHeader title={"Warehouses"} description={"Stores and warehouses."} />
      <SupplyWarehousesView />
    </>
  )
}
