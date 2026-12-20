import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OfferingsView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Offerings" }

export default function OfferingsPage() {
  return (
    <>
      <PageHeader
        title={"Offerings"}
        description={"Offerings patients can book."}
      />
      <OfferingsView />
    </>
  )
}
