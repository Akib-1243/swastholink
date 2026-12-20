import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PharmacyRefillsView } from "@/features/pharmacy"

export const metadata: Metadata = { title: "Refills" }

export default function PharmacyRefillsPage() {
  return (
    <>
      <PageHeader
        title={"Refills"}
        description={"Refill requests awaiting review."}
      />
      <PharmacyRefillsView />
    </>
  )
}
