import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyCatalogView } from "@/features/supply"

export const metadata: Metadata = { title: "Catalog" }

export default function SupplyCatalogPage() {
  return (
    <>
      <PageHeader
        title={"Catalog"}
        description={"Products this workspace stocks."}
      />
      <SupplyCatalogView />
    </>
  )
}
