import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ListingDetailView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Listings detail" }

export default function ListingsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Listings detail"}
        description={"One listing with its facts and allowed actions."}
      />
      <ListingDetailView />
    </>
  )
}
