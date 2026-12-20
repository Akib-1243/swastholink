import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PharmacyCatalogView } from "@/features/pharmacy"

export const metadata: Metadata = { title: "Catalog" }

export default function PharmacyCatalogPage() {
  return (
    <>
      <PageHeader
        title={"Catalog"}
        description={"Medicines the pharmacy stocks."}
      />
      <PharmacyCatalogView />
    </>
  )
}
