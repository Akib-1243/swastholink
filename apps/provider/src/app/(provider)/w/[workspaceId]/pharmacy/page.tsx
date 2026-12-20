import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PharmacyHubView } from "@/features/pharmacy"

export const metadata: Metadata = { title: "Pharmacy" }

export default function PharmacyPage() {
  return (
    <>
      <PageHeader
        title={"Pharmacy"}
        description={"Catalog, dispensing, inventory and refills."}
      />
      <PharmacyHubView />
    </>
  )
}
