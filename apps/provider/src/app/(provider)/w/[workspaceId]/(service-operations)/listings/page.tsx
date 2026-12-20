import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ListingsView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Listings" }

export default function ListingsPage() {
  return (
    <>
      <PageHeader
        title={"Listings"}
        description={"Service listings published by this workspace."}
      />
      <ListingsView />
    </>
  )
}
