import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OfferingDetailView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Offerings detail" }

export default function OfferingsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Offerings detail"}
        description={"One offering with its facts and allowed actions."}
      />
      <OfferingDetailView />
    </>
  )
}
